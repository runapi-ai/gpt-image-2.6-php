<?php

declare(strict_types=1);

namespace RunApi\GptImage26\Resources;

use RunApi\Core\Http\HttpClient;
use RunApi\Core\Models\TaskCreateResponse;
use RunApi\Core\RequestOptions;
use RunApi\Core\Resources\TypedConfiguredResource;
use RunApi\GptImage26\Models\CompletedImageTaskResponse;
use RunApi\GptImage26\Models\ImageTaskResponse;

/**
 * Modifies images by applying prompt-described changes to 1-16 source images.
 */
readonly class EditImage extends TypedConfiguredResource
{
    /**
     * Submits an image editing task and returns a task reference for polling.
     *
     * The output format defaults to png. Resolutions 2k and 4k require an explicit
     * aspect ratio other than auto; 4k does not support the square 1:1 ratio.
     *
     * @param array{
     *   model: string,
     *   prompt: string,
     *   source_image_urls: list<string>,
     *   callback_url?: string,
     *   aspect_ratio?: 'auto'|'1:1'|'3:2'|'2:3'|'4:3'|'3:4'|'5:4'|'4:5'|'16:9'|'9:16'|'2:1'|'1:2'|'3:1'|'1:3'|'21:9'|'9:21',
     *   output_resolution?: '1k'|'2k'|'4k',
     *   output_format?: 'png',
     *   background?: string
     * } $params
     */
    public function create(array $params, ?RequestOptions $options = null): TaskCreateResponse
    {
        return parent::create($params, $options);
    }

    /**
     * Retrieves the current state and results of an image editing task by id.
     */
    public function get(string $id, ?RequestOptions $options = null): ImageTaskResponse
    {
        $response = parent::get($id, $options);

        /** @var ImageTaskResponse $response */
        return $response;
    }

    /**
     * Submits an image editing task and polls until it completes or fails.
     *
     * The output format defaults to png. Resolutions 2k and 4k require an explicit
     * aspect ratio other than auto; 4k does not support the square 1:1 ratio.
     *
     * @param array{
     *   model: string,
     *   prompt: string,
     *   source_image_urls: list<string>,
     *   callback_url?: string,
     *   aspect_ratio?: 'auto'|'1:1'|'3:2'|'2:3'|'4:3'|'3:4'|'5:4'|'4:5'|'16:9'|'9:16'|'2:1'|'1:2'|'3:1'|'1:3'|'21:9'|'9:21',
     *   output_resolution?: '1k'|'2k'|'4k',
     *   output_format?: 'png',
     *   background?: string
     * } $params
     */
    public function run(array $params, ?RequestOptions $options = null): CompletedImageTaskResponse
    {
        $response = parent::run($params, $options);

        /** @var CompletedImageTaskResponse $response */
        return $response;
    }

    /**
     * Create the resource using the shared RunAPI HTTP transport.
     */
    public static function fromHttp(HttpClient $http): self
    {
        return new self(
            $http,
            '/api/v1/gpt_image_2_6/edit_image',
            ImageTaskResponse::class,
            CompletedImageTaskResponse::class,
            'edit-image',
            ImageTaskResponse::class,
            CompletedImageTaskResponse::class,
        );
    }
}
