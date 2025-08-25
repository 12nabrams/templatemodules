<?php

namespace Drupal\hello_world\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Response;

class HelloWorldController extends ControllerBase {

  public function hello() {
    return new Response('Hello World!');
  }

}
