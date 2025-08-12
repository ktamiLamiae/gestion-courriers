<?php

namespace App\Repositories;

use App\Models\Courrier;

interface CourrierRepositoryInterface

{
    public function saveOrUpdate($criteria, $data = []);
    public function storeFile($file);
    public function handleStatut(Courrier $courrier, $statutId);
}

