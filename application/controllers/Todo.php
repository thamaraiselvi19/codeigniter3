<?php
class Todo extends  CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('form_validation');
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('todo_model');
       
    }

    // register page

    public function register_form()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('user_name', 'NAME', 'required');
        $this->form_validation->set_rules('user_email', 'EMAIL', 'required|valid_email|is_unique[users.user_email]');
        $this->form_validation->set_rules('user_password', 'PASSWORD', 'required');
        if ($this->form_validation->run() == FALSE) {
            //when validation wrong that reload same page
            $this->load->view('todo_register');
        } else {
            if ($this->input->post('submit')) {
                $plain_password=$this->input->post('user_password');
                $hashed_password=password_hash($plain_password,PASSWORD_DEFAULT);
                $result['user_name'] = $this->input->post('user_name');
                $result['user_email'] = $this->input->post('user_email');
                $result['user_password']=$hashed_password;
                $ans = $this->todo_model->savedata($result);
                redirect('register_home');
            }
        }
    }
//login page


    public function login_form()
    {
        $this->form_validation->set_rules('user_email', 'EMAIL', 'required');
        $this->form_validation->set_rules('user_password', 'PASSWORD', 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('todo_login');
        } else {
            if ($this->input->post('submit')) {
                $email = $this->input->post('user_email');
                $entered_password=$this->input->post('user_password');
                $user = $this->todo_model->logindata($email);
                if ($user !== null) {
                      $stored_password=$user->user_password;
                    if (password_verify($entered_password,$stored_password)) 
                    {
                        $this->session->set_userdata('id',$user->user_id);
                        if($this->session->userdata('id'))
                        {
                            redirect('get');
                        }
                        else
                        {
                         redirect('login');
                        }
                    } 
                    else
                    {
                        $result['message'] = "password is incorrect";
                        $this->load->view('todo_login', $result);
                    }
                }
                 else {
                    $result['message']="Email user not found";
                    $this->load->view('todo_login', $result);
                }
            }
        }
    }
    // logout page



    public function logout()
    {
        $this->session->unset_userdata('user_id');
        $this->session->sess_destroy('user_id');
        redirect('login');
    }


    //add

    public function add_form()
    {
        if ($this->input->post('submit')) 
           {
            $id=$this->session->userdata('id');
            $list['user_id']= $id;         
            $list['item'] = $this->input->post('item');
            $list['quantity'] = $this->input->post('quantity');
            $this->todo_model->addlist($list);
            redirect('get');
        }
    }


    //get list


    public function get()
    { 
        $id=$this->session->userdata('id');
        $data['getting'] = $this->todo_model->getlist($id);
       //print_r($data);
        //exit;
        $this->load->view('maintodolist', $data);
    }
    
    //mark us done


     public function markusdone()
     {
        $id=$this->input->get('id');
        $value=1;
        $result= $this->todo_model->markusdone_byid($id,$value);
        $this->load->view('maintodolist',$result);
        redirect('get');
     }


     
    //delete by id


    public function delete()
    {
        $id = $this->input->get('id');
        $a = $this->todo_model->deletebyid($id);
        redirect('todo/get');
    }

    //edit


    public function edit()
    {
        $id = $this->input->get('id');
        $data['row'] = $this->todo_model->getingbyid($id);
        $this->load->view('todoedit', $data);
    }

    public function edit_row()
    {
        if ($this->input->post('submit'))
        {
          $data['item']=$this->input->post('item');
          $data['quantity']=$this->input->post('quantity');
          $result=$this->todo_model->updaterow($data,$id);
          if($result == true)
          {
           redirect('Todo/get');
          }
        }
    }
}

?>