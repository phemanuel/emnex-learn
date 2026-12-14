<style>[data-staff-password-setup] [hidden]{display:none!important}</style>
<fieldset class="cat-dependencies" data-staff-password-setup style="min-width:0;color:#000">
    <legend><strong>Password setup</strong></legend>
    <label>Setup method<select name="password_setup" data-password-method required>
        <?php foreach (['generated'=>'Generate temporary password','manual'=>'Set temporary password','email'=>'Send password setup link by email'] as $method=>$caption) { ?>
            <option value="{{ $method }}" {{ old('password_setup','generated') === $method ? 'selected' : '' }}>{{ $caption }}</option>
        <?php } ?>
    </select></label>
    <div data-password-manual <?php if(old('password_setup','generated')!=='manual'){ ?>hidden<?php } ?>>
        <label>Temporary password<input name="password" type="password" minlength="12" maxlength="72" autocomplete="new-password" <?php if(old('password_setup','generated')!=='manual'){ ?>disabled<?php } else { ?>required<?php } ?>></label>
        <label>Confirm temporary password<input name="password_confirmation" type="password" minlength="12" maxlength="72" autocomplete="new-password" <?php if(old('password_setup','generated')!=='manual'){ ?>disabled<?php } else { ?>required<?php } ?>></label>
        <label class="cat-check"><input type="checkbox" data-password-show> Show passwords</label>
        <p style="color:#000">Use at least 12 characters, preferably a unique passphrase. Both entries must match.</p>
    </div>
    <p data-password-generated <?php if(old('password_setup','generated')!=='generated'){ ?>hidden<?php } ?> style="color:#000">A secure password will be displayed once after saving. Copy it and share it securely.</p>
    <p data-password-email <?php if(old('password_setup','generated')!=='email'){ ?>hidden<?php } ?> style="color:#000">Requires a real email address and configured mail service. The user sets their own password using a secure reset link.</p>
    <p style="color:#000"><strong>Temporary passwords must be changed at first login.</strong> Existing accounts use the separate Reset password action.</p>
    <noscript><p>JavaScript is required to select a different setup method. Reload with JavaScript enabled or use the default generated password.</p></noscript>
</fieldset>
<script defer src="{{ asset('js/eduvelis-staff-password.js') }}?v=4914"></script>
