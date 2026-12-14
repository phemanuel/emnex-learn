<?php
    // Only explicitly recognised user-facing flash keys; never serialize the session.
    $evToastFeed = [];
    foreach (['success'=>'success','status'=>'success','error'=>'error','warning'=>'warning','info'=>'info','message'=>'info'] as $evKey=>$evType) {
        $evValue = session($evKey);
        if (is_string($evValue) && trim($evValue) !== '') $evToastFeed[] = [$evType, [$evValue]];
    }
    $evValidation = [];
    if (isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag) {
        foreach ($errors->getBags() as $evBag) foreach ($evBag->all() as $evMessage) {
            if (is_string($evMessage) && trim($evMessage) !== '') $evValidation[] = $evMessage;
        }
    }
    if ($evValidation) $evToastFeed[] = ['error', array_values(array_unique($evValidation))];
?>
<?php if ($evToastFeed) { ?>
<div id="ev-toast-feed" hidden>
<?php foreach ($evToastFeed as [$evType,$evMessages]) { ?>
    <div data-ev-toast-type="{{ $evType }}">
    <?php foreach ($evMessages as $evMessage) { ?><p>{{ $evMessage }}</p><?php } ?>
    </div>
<?php } ?>
</div>
<noscript><style>#ev-toast-feed[hidden]{display:block!important;margin:1rem;padding:1rem;background:#fff;color:#000;border:2px solid #3730a3}#ev-toast-feed:empty{display:none!important}</style></noscript>
<?php } ?>
