<?php
namespace App\Services\Cbt;

use App\Models\{Tenant,Question};
use App\Services\Tenancy\TenantContext;
use App\Services\Authorization\ModuleAccess;
use App\Services\Audit\ActivityLogService;
use Illuminate\Support\Facades\{DB,Validator,Storage};
use Illuminate\Validation\ValidationException;
use Illuminate\Http\UploadedFile;

final class QuestionBankService
{
    public const TYPES=['single_choice','multiple_choice','true_false','fill_blank','short_answer','essay'];
    public function __construct(private TenantContext $context,private ModuleAccess $access,private ActivityLogService $audit,private QuestionRepositoryControls $controls){}
    public function id():int{return (int)$this->context->tenant()->id;}
    public function table(string $table){return DB::table($table)->where('tenant_id',$this->id());}
    public function member():?int{return $this->context->platformActor()===null?(int)$this->context->membership()->id:null;}
    public function fail(string $field,string $message):never{throw ValidationException::withMessages([$field=>$message]);}
    public function locked(string $action,callable $callback){return DB::transaction(function()use($action,$callback){Tenant::query()->lockForUpdate()->findOrFail($this->id());$this->access->require('admin.dashboard','cbt.question_bank.view','cbt.question_bank.'.$action);return $callback();});}
    public function insert(string $table,array $data):int{return DB::table($table)->insertGetId($data+['tenant_id'=>$this->id(),'created_at'=>now(),'updated_at'=>now()]);}
    public function record(string $action,string $message,array $metadata=[]):void{$this->audit->record('cbt.question_bank',$action,$message,newValues:$metadata);}
    public function limit():?int{
        $raw=DB::table('tenant_features as tf')->join('features as f','f.id','=','tf.feature_id')->join('subscription_items as si',function($j){$j->on('si.id','=','tf.subscription_item_id')->on('si.tenant_id','=','tf.tenant_id')->on('si.feature_id','=','tf.feature_id');})->where('tf.tenant_id',$this->id())->where('f.code','cbt.question_bank')->value('si.limits');
        $limits=json_decode($raw??'{}',true,512,JSON_THROW_ON_ERROR);return isset($limits['limit'])?(int)$limits['limit']:null;
    }
    public function remaining():?int{$limit=$this->limit();return $limit===null?null:max(0,$limit-$this->table('questions')->where('status','!=','archived')->count());}
    public function capacity(int $count=1):void{if(($remaining=$this->remaining())!==null&&$count>$remaining)$this->fail('capacity','Question bank capacity has been reached.');}
    public function latest(int $id){return $this->table('question_versions')->where('question_id',$id)->orderByDesc('version')->firstOrFail();}
    public function question(int $id){return $this->table('questions')->where('id',$id)->firstOrFail();}
    public function options(int $version){return $this->table('question_options')->where('question_version_id',$version)->orderBy('position')->get();}
    public function attachments(int $version){return $this->table('question_attachments')->where('question_version_id',$version)->orderBy('position')->get();}
    public function taxonomy():array{return ['subjects'=>$this->table('subjects')->orderBy('name')->get(),'topics'=>$this->table('topics')->orderBy('name')->get(),'banks'=>$this->table('question_banks')->orderBy('name')->get()];}
    public function listing(array $filters=[]){
        $latest=$this->table('question_versions')->selectRaw('question_id, MAX(version) as latest_version')->groupBy('question_id');
        return DB::table('questions as q')->join('question_banks as b',fn($j)=>$j->on('b.id','=','q.question_bank_id')->on('b.tenant_id','=','q.tenant_id'))->leftJoin('subjects as s',fn($j)=>$j->on('s.id','=','b.subject_id')->on('s.tenant_id','=','q.tenant_id'))->leftJoin('topics as t',fn($j)=>$j->on('t.id','=','q.topic_id')->on('t.tenant_id','=','q.tenant_id'))->joinSub($latest,'lv',fn($j)=>$j->on('lv.question_id','=','q.id'))->join('question_versions as v',fn($j)=>$j->on('v.question_id','=','q.id')->on('v.version','=','lv.latest_version')->on('v.tenant_id','=','q.tenant_id'))->where('q.tenant_id',$this->id())
        ->when($filters['q']??null,fn($q,$v)=>$q->where('v.body','like','%'.$v.'%'))->when($filters['subject']??null,fn($q,$v)=>$q->where('b.subject_id',$v))->when($filters['bank']??null,fn($q,$v)=>$q->where('b.id',$v))->when($filters['topic']??null,fn($q,$v)=>$q->where('q.topic_id',$v))->when($filters['difficulty']??null,fn($q,$v)=>$q->where('q.difficulty',$v))->when($filters['type']??null,fn($q,$v)=>$q->where('v.type',$v))->when($filters['status']??null,fn($q,$v)=>$q->where('q.status',$v))->select('q.id','q.status','q.is_locked','q.is_enabled','q.access_mode','q.difficulty','b.name as bank','s.name as subject','t.name as topic','v.body','v.type','v.marks','v.version','v.grading_config')->orderByDesc('q.id');
    }
    public function validate(array $input):array{
        $d=Validator::make($input,['bank_id'=>'required|integer|min:1','topic_id'=>'nullable|integer|min:1','type'=>'required|in:'.implode(',',self::TYPES),'body'=>'required|string|max:12000','difficulty'=>'required|in:easy,medium,hard','marks'=>'required|numeric|min:0.0001|max:10000|decimal:0,4','negative_marks'=>'nullable|numeric|min:0|max:10000|decimal:0,4','explanation'=>'nullable|string|max:12000','options'=>'nullable|array|max:12','options.*'=>'nullable|string|max:3000','correct'=>'nullable|array|max:12','correct.*'=>'integer|min:1|max:12|distinct','accepted'=>'nullable|string|max:6000','grading_method'=>'nullable|in:manual,exact,criteria,hybrid,automatic','criteria_text'=>'nullable|string|max:12000','status'=>'required|in:draft,active'])->validate();
        $bank=$this->table('question_banks')->where('id',$d['bank_id'])->where('status','active')->first();if(!$bank)$this->fail('bank_id','Select an active question bank in this organisation.');
        if($bank->subject_id&&!$this->table('subjects')->where('id',$bank->subject_id)->where('status','active')->exists())$this->fail('bank_id','The subject is inactive.');
        if(!empty($d['topic_id'])&&(!$bank->subject_id||!$this->table('topics')->where('id',$d['topic_id'])->where('subject_id',$bank->subject_id)->exists()))$this->fail('topic_id','Topic must belong to the selected bank subject.');
        $this->controls->assertEditable($this->controls->placement((int)$d['bank_id'],empty($d['topic_id'])?null:(int)$d['topic_id']));
        $d['body']=trim($d['body']);if($d['body']==='')$this->fail('body','Question is required.');
        $d['negative_marks']=$d['negative_marks']??0;if((float)$d['negative_marks']>(float)$d['marks'])$this->fail('negative_marks','Negative marks cannot exceed marks.');
         $subjective=in_array($d['type'],['short_answer','essay'],true);$method=$subjective?($d['grading_method']??'manual'):'automatic';if($subjective&&$method==='automatic')$this->fail('grading_method','Select a specific grading method.');$criteria=[];if($method==='exact'&&$d['type']!=='short_answer')$this->fail('grading_method','Accepted-answer grading is for short answers only.');if(in_array($method,['criteria','hybrid'],true)){try{$criteria=FlexibleGrading::parse($d['criteria_text']??'');}catch(\InvalidArgumentException $e){$this->fail('criteria_text',$e->getMessage());}}$d['grading_method']=$method;$d['criteria']=$criteria;
        $options=[];$correct=array_map('intval',$d['correct']??[]);$answers=[];
        if(in_array($d['type'],['single_choice','multiple_choice','true_false'],true)){
            $raw=$d['type']==='true_false'?['True','False']:($d['options']??[]);
            foreach($raw as $i=>$value){if(!is_int($i)||$i<0||$i>11)$this->fail('options','Invalid option position.');$value=trim((string)$value);if($value!=='')$options[(int)$i+1]=$value;}
            if(count($options)<2||count(array_unique(array_map(fn($x)=>mb_strtolower($x),$options)))!==count($options))$this->fail('options','Provide at least two distinct options.');
            if(array_diff($correct,array_keys($options))||($d['type']==='multiple_choice'?count($correct)<2:count($correct)!==1))$this->fail('correct','Select the required number of correct, non-empty options.');
        }elseif($d['type']==='fill_blank'||$method==='exact'){
            $answers=array_values(array_unique(array_filter(array_map('trim',preg_split('/\R/u',$d['accepted']??'')),fn($s)=>$s!=='')));if(!$answers)$this->fail('accepted','Provide accepted answers, one per line.');if(count($answers)>30)$this->fail('accepted','Maximum 30 accepted answers.');
        }
        $d['options']=$options;$d['correct']=$options?$correct:[];$d['answers']=$answers;return $d;
    }
    public function save(array $d,?int $id=null,?array $image=null,?int $copyVersion=null):int{
        if(!DB::transactionLevel())throw new \LogicException('Question writes require a transaction');
        $d=$this->validate($d);$previous=null;
        if($id===null){$this->capacity();$id=$this->insert('questions',['question_bank_id'=>$d['bank_id'],'topic_id'=>$d['topic_id']??null,'difficulty'=>$d['difficulty'],'status'=>$d['status'],'created_by_id'=>$this->member()]);$version=1;}
        else{$q=$this->question($id);if($q->status==='archived')$this->fail('status','Restore the question before editing.');$this->controls->assertEditable($this->controls->chain('questions',$id));$previous=$this->latest($id);$version=$previous->version+1;$this->table('questions')->where('id',$id)->update(['question_bank_id'=>$d['bank_id'],'topic_id'=>$d['topic_id']??null,'difficulty'=>$d['difficulty'],'status'=>$d['status'],'updated_at'=>now()]);}
        $v=$this->insert('question_versions',['question_id'=>$id,'version'=>$version,'type'=>$d['type'],'body'=>$d['body'],'explanation'=>$d['explanation']??null,'marks'=>$d['marks'],'answer_key'=>json_encode(['accepted'=>$d['answers']],JSON_THROW_ON_ERROR),'grading_config'=>json_encode(['negative_marks'=>$d['negative_marks'],'manual'=>in_array($d['grading_method'],['manual','hybrid'],true),'method'=>$d['grading_method'],'criteria'=>$d['criteria'],'matching'=>'case_insensitive_trimmed','multiple_choice'=>'all_or_nothing'],JSON_THROW_ON_ERROR),'published_at'=>$d['status']==='active'?now():null]);
        foreach($d['options'] as $position=>$body)$this->insert('question_options',['question_version_id'=>$v,'body'=>$body,'position'=>$position,'is_correct'=>in_array($position,$d['correct'],true)]);
        if($image){$media=$this->insert('media_files',$image+['uploaded_by_id'=>$this->member(),'status'=>'ready']);$this->insert('question_attachments',['question_version_id'=>$v,'media_file_id'=>$media,'position'=>0]);}
        elseif($copyVersion||$previous){foreach($this->attachments($copyVersion??$previous->id) as $a)$this->insert('question_attachments',['question_version_id'=>$v,'media_file_id'=>$a->media_file_id,'position'=>$a->position]);}
        $this->record($previous?'updated':'created','Question version saved',['question_id'=>$id,'version'=>$version,'status'=>$d['status']]);return $id;
    }
    public function formData(int $id):array{$q=$this->question($id);$v=$this->latest($id);$o=$this->options($v->id);$options=array_fill(0,12,'');foreach($o as $option)$options[$option->position-1]=$option->body;return ['bank_id'=>$q->question_bank_id,'topic_id'=>$q->topic_id,'type'=>$v->type,'body'=>$v->body,'difficulty'=>$q->difficulty,'marks'=>$v->marks,'negative_marks'=>json_decode($v->grading_config??'{}',true)['negative_marks']??0,'explanation'=>$v->explanation,'options'=>$options,'correct'=>$o->where('is_correct',true)->pluck('position')->map(fn($x)=>(int)$x)->all(),'accepted'=>implode("\n",json_decode($v->answer_key??'{}',true)['accepted']??[]),'grading_method'=>FlexibleGrading::method($v->type,json_decode($v->grading_config??'{}',true)),'criteria_text'=>FlexibleGrading::text(json_decode($v->grading_config??'{}',true)['criteria']??[]),'status'=>$q->status==='active'?'active':'draft','version'=>$v->version];}
    public function status(int $id,string $status):void{$q=$this->question($id);$this->controls->assertEditable($this->controls->chain('questions',$id));if($status==='draft'&&$q->status==='archived')$this->capacity();if($status==='draft'&&$q->status!=='archived')$this->fail('status','Only archived questions can be restored.');$this->table('questions')->where('id',$id)->update(['status'=>$status,'updated_at'=>now()]);$this->record('status_changed','Question status changed',['question_id'=>$id,'status'=>$status]);}
    public function duplicate(int $id):int{$this->controls->assertEditable($this->controls->chain('questions',$id));$d=$this->formData($id);$d['status']='draft';return $this->save($d,null,null,$this->latest($id)->id);}
    public function image(UploadedFile $file):array{$path=$file->store('question-images/'.$this->id(),'local');if(!$path)throw new \RuntimeException('Image storage failed');return ['disk'=>'local','path'=>$path,'mime_type'=>$file->getMimeType(),'size_bytes'=>$file->getSize(),'original_name'=>mb_substr($file->getClientOriginalName(),0,255),'checksum'=>hash_file('sha256',$file->getRealPath())];}
}
