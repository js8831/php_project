<?php

if ($this->msgError) { ?>
    <div class="alert alert-danger" role="alert">
        <?= $this->msgError ?>
    </div>
<?php }

if ($this->msgSuccess) { ?>
    <div class="alert alert-succes" role="alert">
        <?= $this->msgSucces ?>
    </div>

<?php } ?>