/* Eduvelis shared notification API. Plain text only; no HTML or session secrets. */
(function(){'use strict';
 if(window.EduvelisToast)return;
 var stack,live,urgent,active=new Map(),channels=new Map();
 var types={success:['Success','✓'],error:['Action failed','!'],warning:['Warning','!'],info:['Information','i']};
 function place(){var root=document.fullscreenElement||document.webkitFullscreenElement||document.body;if(root===document.documentElement)root=document.body;if(root&&stack&&stack.parentNode!==root){root.appendChild(stack);root.appendChild(live);root.appendChild(urgent);}}
 function init(){if(stack||!document.body)return;stack=document.createElement('section');stack.id='ev-toast-stack';stack.setAttribute('aria-label','Notifications');live=document.createElement('div');urgent=document.createElement('div');[live,urgent].forEach(function(el){el.className='ev-toast-live';el.setAttribute('aria-atomic','true');});live.setAttribute('aria-live','polite');urgent.setAttribute('aria-live','assertive');place();document.addEventListener('fullscreenchange',place);document.addEventListener('webkitfullscreenchange',place);}
 function messages(value){return (Array.isArray(value)?value:[value]).filter(function(v){return typeof v==='string'&&v.trim();}).map(function(v){return v.trim();}).filter(function(v,i,a){return a.indexOf(v)===i;});}
 function show(type,value,options){init();if(!stack)return;options=options||{};if(!Object.prototype.hasOwnProperty.call(types,type))type='info';var lines=messages(value);if(!lines.length)return;var signature=JSON.stringify([type,lines]);var key=options.key;
  if(key&&channels.get(key)===signature)return;
  if(key){clear(key);channels.set(key,signature);}
  if(active.has(signature)){if(key)active.get(signature).keys.add(key);return;}
  var item=document.createElement('article');item.className='ev-toast ev-toast-'+type;
  var icon=document.createElement('span');icon.className='ev-toast-icon';icon.setAttribute('aria-hidden','true');icon.textContent=types[type][1];
  var content=document.createElement('div');content.className='ev-toast-content';var title=document.createElement('strong');title.className='ev-toast-title';title.textContent=types[type][0];content.appendChild(title);
  lines.forEach(function(line){var p=document.createElement('p');p.className='ev-toast-message';p.textContent=line;content.appendChild(p);});
  var close=document.createElement('button');close.type='button';close.className='ev-toast-close';close.setAttribute('aria-label','Dismiss '+types[type][0].toLowerCase()+' notification');close.textContent='×';
  item.appendChild(icon);item.appendChild(content);item.appendChild(close);stack.appendChild(item);
  var timer=null,remaining=type==='success'?6000:8000,started=0,hover=false,focus=false;var persistent=type==='error'||type==='warning'||options.persistent===true;
  function remove(){if(timer!==null)clearTimeout(timer);timer=null;item.remove();active.delete(signature);}
  function pause(){if(timer!==null){clearTimeout(timer);timer=null;remaining=Math.max(0,remaining-(Date.now()-started));}}
  function resume(){if(persistent||hover||focus||timer!==null)return;started=Date.now();timer=setTimeout(remove,remaining);}
  close.addEventListener('click',remove);item.addEventListener('mouseenter',function(){hover=true;pause();});item.addEventListener('mouseleave',function(){hover=false;resume();});item.addEventListener('focusin',function(){focus=true;pause();});item.addEventListener('focusout',function(e){if(!item.contains(e.relatedTarget)){focus=false;resume();}});
  active.set(signature,{remove:remove,keys:new Set(key?[key]:[])});resume();
  var announcer=type==='error'||type==='warning'?urgent:live;announcer.textContent=types[type][0]+': '+lines.join(' ');
 }
 function clear(key){if(!channels.has(key))return;var signature=channels.get(key);channels.delete(key);var entry=active.get(signature);if(entry){entry.keys.delete(key);if(!entry.keys.size)entry.remove();}}
 function boot(){init();var feed=document.getElementById('ev-toast-feed');if(feed){Array.from(feed.querySelectorAll('[data-ev-toast-type]')).forEach(function(group){show(group.getAttribute('data-ev-toast-type'),Array.from(group.querySelectorAll('p')).map(function(p){return p.textContent;}));});}}
 window.EduvelisToast={show:show,clear:clear,success:function(v,o){show('success',v,o);},error:function(v,o){show('error',v,o);},warning:function(v,o){show('warning',v,o);},info:function(v,o){show('info',v,o);}};
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',boot);else boot();
})();
