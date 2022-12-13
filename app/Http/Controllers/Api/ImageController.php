<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeletePhotoRequest;
use App\Repositories\ImageRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class ImageController extends ApiController
{
    public function __construct(ImageRepository $imageRepository)
    {
        $this->imageRepository = $imageRepository;
    }

    /**
     * @OA\Post(
     *  path="/user/profile/avatar",
     *  operationId="profileAvatar",
     *  tags={"User"},
     *  summary="Add or Change User Profile Picture",
     *  description="Upload User Profile Picture",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      required=true,
     *      description="Upload User Profile Picture",
     *      @OA\MediaType(
     *          mediaType="multipart/form-data",
     *          @OA\Schema(
     *              required={"avatar"},
     *              @OA\Property(property="avatar", type="string", format="binary"),
     *          )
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

    public function create(Request $request)
    {
        try {
            $user = Auth::user();
            if ($request->hasFile('avatar')) {
                if ($user->getFirstMedia('avatar')) {
                    $user->clearMediaCollection('avatar');
                }
                $photoInstance = $user->addMediaFromRequest('avatar')->toMediaCollection('avatar', 'azure');
                return $this->sendResponse($photoInstance, "Profile Image Uploaded successfully");
            }
            return $this->sendError("file not found");
        } catch (Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    /**
     * @OA\Post(
     *  path="/user/profile/photos",
     *  operationId="UploadProfilePhotos",
     *  tags={"User"},
     *  summary="Upload User Photos",
     *  description="Upload User Photos",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      required=true,
     *      description="Upload User Photos",
     *      @OA\MediaType(
     *          mediaType="multipart/form-data",
     *          @OA\Schema(
     *              required={"photos"},
     *              @OA\Property(
     *                  property="photos",
     *                  type="array",
     *                  @OA\Items(
     *                      type="string",
     *                      format="binary"
     *                  )
     *              ),
     *          )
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

    public function store(Request $request)
    {
        try {
            $user = Auth::user();

            if ($request->hasFile('photos')) {
                $photos = $user->getMedia('photos')->toArray();
                $galleryCount = count($photos);
                $canUpload = 12 - $galleryCount;

                if ($galleryCount >= 12) {
                    return $this->sendError("Can't upload images, there is already 12 images in the gallery.");
                } else if (count($request->photos) > $canUpload) {
                    return $this->sendError("Can't upload more than " . $canUpload . " images, there is already " . $galleryCount . " images in the gallery.");
                } else {
                    $fileAdders = $user->addMultipleMediaFromRequest(['photos'])
                        ->each(function ($fileAdder) {
                            $fileAdder->toMediaCollection('photos', 'azure');
                        });
                    return $this->sendResponse($fileAdders, "Images upload successfully");
                }
            }

            return $this->sendError("Images not found");
        } catch (FileException $exception) {
            return $this->sendError($exception->getMessage());
        }
    }
    /**
     * @OA\GET(
     *  path="/user/profile/avatar",
     *  operationId="getProfileAvatar",
     *  tags={"User"},
     *  summary="Fetch User Profile Picture",
     *  description="Fetch User Profile Picture",
     *  security={{ "api_key_security": {} }},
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

    public function show()
    {
        try {
            $user = Auth::user();
            $avatar = $user->getMedia('avatar')->first();
            return $this->sendResponse($avatar, "Success");
        } catch (Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    /**
     * @OA\GET(
     *  path="/user/profile/photos",
     *  operationId="profilePhotos",
     *  tags={"User"},
     *  summary="Fetch User Photos",
     *  description="Fetch User Photos",
     *  security={{ "api_key_security": {} }},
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
    public function index()
    {
        try {
            $user = Auth::user();

            // $avatar = $user->getMedia('avatar')->toArray();
            $photos = $user->getMedia('photos')->toArray();
            // $gallery = array_merge($avatar, $photos);
            // dd(array_values($gallery));
            return $this->sendResponse($photos, "Success");
        } catch (Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    /**
     * @OA\Delete(
     *  path="/user/profile/photos",
     *  operationId="deletePhoto",
     *  tags={"User"},
     *  summary="Delete photo from gallery",
     *  description="Delete photo",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      required=true,
     *      @OA\JsonContent(
     *          required={"file_id"},
     *          @OA\Property(property="file_id", type="integer")
     *      )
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

    public function delete(DeletePhotoRequest $request)
    {
        try {
            $data = $this->imageRepository->deletePhoto($request);
            return $this->sendResponse($data, 'Photo deleted successfully');
        } catch (Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    /**
     * @OA\Post(
     *  path="/user/profile/set-profile-picture",
     *  operationId="setUserProfile",
     *  tags={"User"},
     *  summary="Set user profile picture from gallery",
     *  description="Set user profile picture from gallery",
     *  security={{ "api_key_security": {} }},
     *  @OA\RequestBody(
     *      required=true,
     *      @OA\JsonContent(
     *          required={"file_id"},
     *          @OA\Property(property="file_id", type="integer")
     *      )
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

    public function setProfilePicture(Request $request)
    {
        try {
            $media = $this->imageRepository->setProfilePicture($request->all());
            return $this->sendResponse($media, 'success');
        } catch (Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }
}
