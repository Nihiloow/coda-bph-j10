<?php

class DefaultController extends AbstractController
{
    public function index() : void
    {
        $user1 = new User("Mega","Knight","mega@knight.cr","MEGAAAAKNIIIIGHT", new DateTime(), 4);
        $user2 = new User("Chef","Voleuse","jetedeteste@meurt.com","Nerfpls", new DateTime(), 5);
        $test1 = new UserManager() ;
        $test1->create($user2);
        $test1->update(new User("Mega","Gay","mega@gay.cr","MEGAAAAGAAYYYY", new DateTime(), 4));
        // $test1->delete($user2);
        var_dump($test1->findOne($user1));
        var_dump($test1->findAll());
        $this->render("index", []);
    }
}