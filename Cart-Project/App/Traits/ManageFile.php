<?php 

namespace Eraasoft331\Pms\Traits;

class ManageFile
{
    public static $uploadDIR = "public/upload/";

    public static function uploadFile(array $file, ?string $uploadFolder =null,$allowedExt=['jpg','png','pdf'])
    {
        $fileName = $file['name'];

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if(!in_array($ext, $allowedExt)){
            return null;
        }
        $realpath = realpath(__DIR__ . '/../../') . "/" . self::$uploadDIR;

        if(isset($uploadFolder)){
            $pathFolder = $realpath . $uploadFolder ;
            
        }else{
            $pathFolder = $realpath ;
        }

        if(!is_dir($pathFolder)){
            mkdir($pathFolder,0775,true);
        }

        $fullPath = $pathFolder . "/" . $fileName ;


        if(move_uploaded_file($file['tmp_name'], $fullPath)){
            return self::$uploadDIR . $uploadFolder . "/" . $fileName ;
        }
        return null;

    }
}