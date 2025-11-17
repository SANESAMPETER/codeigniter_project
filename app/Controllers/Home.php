<?php

namespace App\Controllers;

use App\Models\StaffModel;

class Home extends BaseController
{
    protected $Staff;

    public function __construct()
    {
        $this->Staff = new StaffModel();
    }

    public function index()
    {
        $data['Staff_details'] = $this->Staff->get_details();
        $data['name'] = 'sam';

        return view('welcome_message', $data);
    }


    public function edit($id)
    {
        // $uri = $this->request->uri;


        $data['Staff_details'] = $this->Staff->get_by_id($id); // No "id:"

        return view('edit', $data);
    }

    public function update($id)
    {
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'gender' => $this->request->getPost('gender'),
            'q_edu' => $this->request->getPost('q_edu'),
            'q_course' => $this->request->getPost('q_course'),
        ];

        // echo"<pre>"; print_r($data); die();
        $this->Staff->update($id, $data);

        return redirect()->to(base_url());
    }

    public function delete($id)
    {
        $this->Staff->delete($id);
        return redirect()->to('/home');
    }
}
