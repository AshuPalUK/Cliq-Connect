<?php

namespace App\Manager;

use App\Services\TwilioSMSService;
use App\Repositories\UserRepository;

class UserManager
{
    public $twilioSMSService;
    public $userRepository;
    public $response;
    public function __construct()
    {
        $this->response = null;
    }
    public function verify(array $data)
    {
        $this->twilioSMSService = new TwilioSMSService;
        $responseData = $this->twilioSMSService->verify($data);
        $this->response['valid'] = $responseData->valid;
        if ($this->response['valid']) {
            $this->response['user'] = $this->isVerifyMobile($data);
            $this->response['message'] = "Mobile number verified";
        } else {
            $this->response['message'] = "Invalid verification code entered!";
        }
        return $this->response;
    }
    public function isVerifyMobile(array $data)
    {
        $this->userRepository = new UserRepository;
        return $this->userRepository->updateVerifyMobile($data);
    }
}
