<?php

namespace App\Http\Controllers\Api;

use App\Manager\UserManager;
use App\Services\TwilioSMSService;
use Illuminate\Http\Request;

class UserController extends ApiController
{
    public $userManager;
    public $response;
    public function __construct()
    {
        $this->response = null;
    }

    /**
     * @OA\Post(
     *  path="/mobile/sendOTP",
     *  operationId="mobileVerification",
     *  tags={"User"},
     *  summary="Mobile Verification ",
     *  description="Send verification code to registered mobile",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      required=true,
     *      description="Mobile number with country code",
     *      @OA\JsonContent(
     *          required={"mobile"},
     *          @OA\Property(property="mobile", type="string", example="+910123456789")
     *      )
     *  ),
     *  @OA\Response(
     *       response=200,
     *       description="Response",
     *       @OA\JsonContent(
     *          @OA\Property(property="success", type="boolean",format="true|false"),
     *          @OA\Property(property="data", type="object"),
     *          @OA\Property(property="message", type="string"),
     *       )
     *  )
     *  )
     */
    public function create(Request $request, TwilioSMSService $twilioSMSService)
    {
        $this->twilioSMSService = $twilioSMSService;
        $this->response = $this->twilioSMSService->sendOTP($request->all());
        return $this->sendResponse($this->response, "Verification Code Sent");
    }

    /**
     * @OA\Post(
     *  path="/mobile/verify",
     *  operationId="mobileVerify",
     *  tags={"User"},
     *  summary="Verify mobile number by OTP code",
     *  description="Verify Mobile number",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      required=true,
     *      description="Mobile number with country code",
     *      @OA\JsonContent(
     *          required={"mobile"},
     *          @OA\Property(property="mobile", type="string", example="+910123456789"),
     *          @OA\Property(property="otp_code", type="string", example="1223456")
     *      )
     *  ),
     *  @OA\Response(
     *       response=200,
     *       description="Response",
     *       @OA\JsonContent(
     *          @OA\Property(property="success", type="boolean",format="true|false"),
     *          @OA\Property(property="data", type="object"),
     *          @OA\Property(property="message", type="string"),
     *       )
     *  )
     *  )
     */
    public function verify(Request $request, UserManager $userManager)
    {
        $this->userManager = $userManager;
        $this->response = $this->userManager->verify($request->all());
        if ($this->response['valid']) {
            return $this->sendResponse($this->response['user'], $this->response['message']);
        }
        return $this->sendError($this->response['message']);
    }
}
