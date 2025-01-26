<?php

Class log {

  const USER_ERROR_DIR = '/tmp/wwwdefault_user-error.log';
  const GENERAL_ERROR_DIR ='/tmp/wwwdefault_general-error.log';

   // User Errors...
    public function user($msg,$username) {
      $date = date('d.m.Y h:i:s');
      $log = $msg."   |  Date:  ".$date."  |  User:  ".$username."\n";
      error_log($log, 3, self::USER_ERROR_DIR);
    }

    //General Errors...

    public function general($msg){
      $date = date('d.m.Y h:i:s');
      $log = $msg."   |  Date:  ".$date."\n";
      error_log($msg."   |  Tarih:  ".$date, 3, self::GENERAL_ERROR_DIR);
    }
}



//$log = new log();
//$log->user($msg,$username); //use for user errors
//$log->general($msg); //use for general errors


function out_stderr($error_msg) {
        $stderr = fopen('php://stderr', 'w'); 
        fwrite($stderr,$error_msg); 
        fclose($stderr); 
}

function out_logfile($log, $clear = true){
  file_put_contents('/tmp/www_default-php.log', (is_object($log) || is_array($log) || is_resource($log) ? json_encode($log, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : $log), (!$clear) ? FILE_APPEND : 0);
}

?>