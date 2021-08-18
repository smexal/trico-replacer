<?php

function upload_form() {
    ?>
    <small>Trico Replacer</small>
    <h1>Datei auswählen</h1>
    <p>Wähle eine Datei aus, in dieser Datei werden dann die Zeichen entsprechend ausgetauscht und eine neue Datei steht zum Download verfügbar.</p>
    <form class="file-upload" enctype="multipart/form-data" action="" method="POST">
        <input type="hidden" name="MAX_FILE_SIZE" value="30000" />
        <input name="_trico_file" type="file" />
        <input type="submit" value="Hochladen" />
    </form>
    <?php
}

?>