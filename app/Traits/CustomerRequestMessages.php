<?php

namespace App\Traits;

trait CustomerRequestMessages
{
     public function messages()
    {
        $result=[
           
            'first_name.min'=>':attribute minumum 3 simvol ola bilər',
            'first_name.max'=>':attribute maksiumum 12 simvol ola bilər',
            'last_name.min'=>':attribute minimum 3 simvol ola bilər',
            'last_name.max'=>':attribute maksiumum 16 simvol ola bilər',
            'email.email'=>':attribute doğru deyil',
            'registrated_at.date'=>':attribute tarix olmalıdır'

      ];

      if($this->destination=='create'){
         $result['first_name.required']=':attribute mütləqdir';
         $result['last_name.required']=':attribute mütləqdir';
         $result['email.required']=':attribute mütləqdir';
         $result['phone.required']=':attribute mütləqdir';
         $result['registrated_at.required']=':attribute mütləqdir';
      }
      return $result;
    }
}