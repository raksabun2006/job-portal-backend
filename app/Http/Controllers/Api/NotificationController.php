<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class NotificationController extends Controller
{
    public function __construct(private NotificationService $notificationService)
    {
    }

    #[OA\Get(
        path: '/api/notifications',
        summary: "List the authenticated user's notifications",
        tags: ['Notifications'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Paginated list of notifications',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Notification')),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(Request $request)
    {
        return NotificationResource::collection(
            $this->notificationService->listForUser($request->user()->id)
        );
    }

    #[OA\Put(
        path: '/api/notifications/{notification}/read',
        summary: 'Mark a notification as read',
        tags: ['Notifications'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'notification', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Notification marked as read',
                content: new OA\JsonContent(ref: '#/components/schemas/Notification')
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function markAsRead(Notification $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        return new NotificationResource($this->notificationService->markAsRead($notification));
    }

    #[OA\Put(
        path: '/api/notifications/read-all',
        summary: "Mark all of the authenticated user's notifications as read",
        tags: ['Notifications'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Number of notifications updated',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'updated', type: 'integer', example: 3),
                ])
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function markAllAsRead(Request $request)
    {
        $count = $this->notificationService->markAllAsRead($request->user()->id);

        return response()->json(['updated' => $count]);
    }
}
