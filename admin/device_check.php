<?php
function isMobile() {
    return preg_match('/(android|iphone|ipad|ipod|mobile|windows phone)/i', $_SERVER['HTTP_USER_AGENT']);
}

if(isMobile()){
    echo "
    <div style='
        display:flex;
        height:100vh;
        justify-content:center;
        align-items:center;
        font-family:Arial;
        text-align:center;
    '>
        <div>
            <h2>Akses Ditolak</h2>
            <p>Panel Admin hanya bisa diakses melalui Desktop / Laptop.</p>
        </div>
    </div>
    ";
    exit;
}
?>