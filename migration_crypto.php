<?php
// Authenticated encryption for a private owner-to-owner migration. No key output.
declare(strict_types=1);
if ($argc !== 5 || !in_array($argv[1], ['encrypt', 'decrypt'], true)) {
    fwrite(STDERR, "Usage: php migration_crypto.php encrypt|decrypt INPUT KEY_FILE OUTPUT\n"); exit(2);
}
[$script,$mode,$input,$keyFile,$output]=$argv;
if (file_exists($output)) { fwrite(STDERR,"Output already exists.\n");exit(2); }
$aad='AtmosRoute laptop migration v1';$magic='ATMOSMIG1';
if ($mode==='encrypt') {
    if(file_exists($keyFile)){fwrite(STDERR,"Key file already exists.\n");exit(2);}
    $key=random_bytes(32);$nonce=random_bytes(12);$tag='';
    $plain=file_get_contents($input);
    if($plain===false)exit(2);
    $cipher=openssl_encrypt($plain,'aes-256-gcm',$key,OPENSSL_RAW_DATA,$nonce,$tag,$aad,16);
    if($cipher===false)exit(2);
    file_put_contents($keyFile,base64_encode($key)."\n",LOCK_EX);
    file_put_contents($output,$magic.$nonce.$tag.$cipher,LOCK_EX);
} else {
    $key=base64_decode(trim((string)file_get_contents($keyFile)),true);
    $data=file_get_contents($input);
    if($key===false||strlen($key)!==32||$data===false||substr($data,0,9)!==$magic){fwrite(STDERR,"Invalid key or migration file.\n");exit(2);}
    $plain=openssl_decrypt(substr($data,37),'aes-256-gcm',$key,OPENSSL_RAW_DATA,substr($data,9,12),substr($data,21,16),$aad);
    if($plain===false){fwrite(STDERR,"Authentication failed. Check the key and file.\n");exit(2);}
    file_put_contents($output,$plain,LOCK_EX);
}
echo "Migration operation verified.\n";
