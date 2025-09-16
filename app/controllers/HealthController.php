<?php

use Phalcon\Mvc\Controller;

class HealthController extends Controller
{

    /**
     * Displays token settings if valid access code supplied
     */
    public function index()
    {
        $this->response->setStatusCode(200, HttpStatusCodes::getMessage(200))->sendHeaders();
        $this->response->setContentType('application/json');
        $this->response->setJsonContent(array(
            'status' => 'success',
            'data'   => 'Health Check Successful'
        ));

        if (!$this->response->isSent()) {
            $this->response->send();
        }
    }
}
