<?php if (session('success')) { ?><div class="cat-alert" role="status">{{ session('success') }}</div><?php } ?>
<?php if ($errors->any()) { ?><div class="cat-error" role="alert"><strong>Please correct the following:</strong><ul><?php foreach ($errors->all() as $error) { ?><li>{{ $error }}</li><?php } ?></ul></div><?php } ?>
