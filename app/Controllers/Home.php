<?php

namespace App\Controllers;

use App\Models\Biodata;

class Home extends BaseController
{
    public function index(): string
    {
        $biodatas = new Biodata();
        $datas = $biodatas->findAll();


        return view('home', ['datas' => $datas]);
    }

    public function tambah(): string
    {
        return view('tambah');
    }

    public function store()
    {
        $models = new Biodata();

        $models->save([
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama'),
            'jenis_kelamin' => $this->request->getPost('jk'),
            'tgl_lahir' => $this->request->getPost('tgl_lahir'),
        ]);

        return redirect()->to('/');
    }

    public function editIndex($id)
    {
        $models = new Biodata();

        $data = $models->where('id', $id)->first();

        return view('edit', ['datas' => $data]);
    }

    public function EditAction($id)
    {
        $models = new Biodata();

        $models->save([
            'id' => $this->request->getPost('id'),
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama'),
            'jenis_kelamin' => $this->request->getPost('jk'),
            'tgl_lahir' => $this->request->getPost('tgl_lahir'),
        ]);

        return redirect()->to('/');
    }

    public function DeleteAction($id)
    {
        $models = new Biodata();

        $models->delete($id);

        return redirect()->to('/');
    }
}
