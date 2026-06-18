<?php

namespace App\Controllers;

use App\Models\SekolahModel;

class Home extends BaseController
{
    public function index()
    {
        $model = new SekolahModel();

        $data['sekolah'] = $model->findAll();

        return view('index', $data);
    }
    public function pengunjung()
{
    $model = new \App\Models\SekolahModel();

    $data['sekolah'] = $model->findAll();

    return view('pengunjung', $data);
}
    public function peta()
    {
        $model = new SekolahModel();

        $data['sekolah'] = $model->findAll();

        return view('peta_pengunjung', $data);
    }
public function dataSekolahPublik()
{
    $model = new \App\Models\SekolahModel();

    $data['sekolah'] = $model->findAll();

    return view('data_sekolah', $data);
}
public function detailSekolah($id)
{
    $model = new \App\Models\SekolahModel();

    $data['sekolah'] = $model->find($id);

    return view('detail_sekolah', $data);
}

}