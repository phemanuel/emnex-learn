<style>
#cp-fullscreen-dialog{border:1px solid #e2e8f0;border-radius:20px;padding:28px;width:min(440px,calc(100% - 40px));box-sizing:border-box;color:#0f172a;background:#fff;box-shadow:0 24px 80px #0f172a40;font-family:inherit}#cp-fullscreen-dialog::backdrop{background:#0f172acc}#cp-fullscreen-dialog h2{margin:12px 0;font-size:23px}#cp-fullscreen-dialog p{color:#475569;line-height:1.6}#cp-fullscreen-dialog .cp-fs-icon{width:52px;height:52px;border-radius:14px;background:#eef2ff;color:#3730a3;display:grid;place-items:center;font-size:28px}#cp-fullscreen-dialog .cp-fs-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:20px}#cp-fullscreen-dialog #cp-fs-error{color:#b91c1c}#cp-fullscreen-dialog button{cursor:pointer}#cp-fullscreen-dialog [hidden]{display:none!important}
</style>
<dialog id="cp-fullscreen-dialog" aria-labelledby="cp-fs-title" aria-describedby="cp-fs-description">
<div class="cp-fs-icon" aria-hidden="true">⛶</div>
<h2 id="cp-fs-title">Enter fullscreen</h2>
<p id="cp-fs-description"></p>
<p id="cp-fs-error" role="alert" hidden></p>
<div class="cp-fs-actions"><button type="button" id="cp-fs-enter">Enter fullscreen</button><button type="button" class="cp-secondary" id="cp-fs-cancel">Cancel</button></div>
</dialog>
