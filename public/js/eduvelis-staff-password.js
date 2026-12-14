(function(){
  'use strict';
  document.querySelectorAll('[data-staff-password-setup]').forEach(function(root){
    var select=root.querySelector('[data-password-method]');
    var manual=root.querySelector('[data-password-manual]');
    var fields=manual.querySelectorAll('input[name="password"],input[name="password_confirmation"]');
    var show=root.querySelector('[data-password-show]');
    function update(){
      var enabled=select.value==='manual';
      manual.hidden=!enabled;
      root.querySelector('[data-password-generated]').hidden=select.value!=='generated';
      root.querySelector('[data-password-email]').hidden=select.value!=='email';
      fields.forEach(function(field){field.disabled=!enabled;field.required=enabled;if(!enabled){field.value='';field.type='password';}});
      if(!enabled) show.checked=false;
    }
    select.addEventListener('change',update);
    show.addEventListener('change',function(){fields.forEach(function(field){field.type=show.checked?'text':'password';});});
    update();
  });
})();
