<?php

class Aficiones extends CI_Controller
{
    public function _remap($method = 'index')
    {
        $target = ($method === 'index') ? 'aficion/r' : 'aficion/' . $method;
        header('Location:' . base_url() . $target);
    }
}
