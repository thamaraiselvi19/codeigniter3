<?php

class todo_model extends CI_Model
{
    //table names are users and todo

//insering data 


    public function savedata($data)
    {
     $this->db->insert('users',$data);
    }

//login data



    public function logindata($user_email)
{
    $this->db->where('LOWER(user_email)', strtolower($user_email));
    $query = $this->db->get('users');
    return $query->num_rows() > 0 ? $query->row() : null;
}

//mark us done



 public function markusdone_byid($id,$value)
{
$data=['user_status'=> $value];
 $this->db->where('id',$id)->update('todo',$data);
 return $this->db->where('id',$id)->get('todo')->row();
}


//add


    public function addlist($list)
    {
       $this->db->insert('todo',$list);
    }


//getting list in database table


    public function getlist($id)
    {
        $res=$this->db->where('user_id',$id)->get('todo');
        return $res->result();
    }


//foregin key adding



//delete


    public function deletebyid($id)
    {
        $this->db->where('id',$id)->delete('todo');
        return true;
    }


//get through id


    public function getingbyid($id)
    {
        return $this->db->where('id', $id)->get('todo')->row();
    }


//update row


    public function updaterow($data, $id)
    {
        $this->db->where('id', $id)->update('todo', $data);
        return true;
    }

}


?>