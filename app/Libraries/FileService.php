<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class FileService
{
    /**
     * Upload a file to a specific directory.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @return string|bool Filename on success, false on failure
     */
    public function upload(UploadedFile $file, string $directory)
    {
        if ($file->isValid() && ! $file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/' . $directory, $newName);
            return $newName;
        }

        return false;
    }

    /**
     * Delete a file from a specific directory.
     *
     * @param string $filename
     * @param string $directory
     * @return bool
     */
    public function delete(string $filename, string $directory)
    {
        $path = ROOTPATH . 'public/' . $directory . '/' . $filename;
        if (file_exists($path)) {
            return unlink($path);
        }
        return false;
    }
}
