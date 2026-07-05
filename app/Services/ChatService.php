<?php

namespace App\Services;

use App\Events\MessageCreated;
use App\Events\MessageDeleted;
use App\Events\SidebarUpdateOnGroupMessageCreate;
use App\Events\SidebarUpdateOnGroupMessageDelete;
use App\Events\SidebarUpdateOnPrivateMessageCreate;
use App\Events\SidebarUpdateOnPrivateMessageDelete;
use App\Http\Resources\MessageResource;
use App\Jobs\DeleteAttachmentFilesJob;
use App\Models\Message;
use App\Repositories\Contracts\GroupRepositoryInterface;
use App\Repositories\Contracts\MessageAttachmentRepositoryInterface;
use App\Repositories\Contracts\MessageRepositoryInterface;
use App\Repositories\Contracts\PrivateConversationRepositoryInterface;
use App\Repositories\Contracts\SidebarRepositoryInterface;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ChatService
{
    public function __construct(
        private MessageRepositoryInterface $messageRepo,
        private GroupRepositoryInterface $groupRepo,
        private PrivateConversationRepositoryInterface $privateConversationRepo,
        private MessageAttachmentRepositoryInterface $attachmentRepo,
        private SidebarRepositoryInterface $sidebarRepo
    ) {}

    // public function sendMessage(array $data): array
    // {
    //     logger()->debug('Start');

    //     $attachments = $data['attachments'] ?? [];
    //     unset($data['attachments']);

    //     $files = [];
    //     $storedPaths = [];
    //     $t = microtime(true);
    //     // 1. Store files first
    //     foreach ($attachments as $file) {

    //         $directory = 'attachments/'.Str::random(32);

    //         $path = $file->store($directory, 'public');

    //         $storedPaths[] = $path;

    //         $files[] = [
    //             'name' => $file->getClientOriginalName(),
    //             'mime' => $file->getClientMimeType(),
    //             'size' => $file->getSize(),
    //             'path' => $path,
    //         ];
    //     }
    //     logger()->debug('Files: '.((microtime(true) - $t) * 1000).' ms');
    //     try {

    //         $t = microtime(true);

    //         return DB::transaction(function () use ($data, $files) {
    //             $s = microtime(true);
    //             $authId = Auth::id();
    //             $data['sender_id'] = $authId;

    //             if ($data['room_type'] === 'user') {
    //                 if (empty($data['conversation_id'])) {
    //                     $conversation = $this->privateConversationRepo->createPrivateConversation($authId, $data['room_id']);
    //                     $data['conversation_id'] = $conversation->id;
    //                 }
    //             } elseif ($data['room_type'] === 'group') {
    //                 $data['group_id'] = $data['room_id'];
    //             }

    //             $receiverId = $data['room_type'] == 'user' ? $data['room_id'] : null;
    //             unset($data['room_type'], $data['room_id']);

    //             $message = $this->messageRepo->createMessage($data);

    //             logger()->debug('Create message: '.((microtime(true) - $s) * 1000).' ms');

    //             $s = microtime(true);

    //             if (! empty($files)) {
    //                 $attachments = [];
    //                 foreach ($files as $file) {
    //                     $attachments[] = ['message_id' => $message->id, ...$file];
    //                 }
    //                 $this->attachmentRepo->createAttachments($attachments);
    //             }

    //             $message->load(['sender:id,name,avatar', 'messageAttachments']);
    //             logger()->debug('Load relations: '.((microtime(true) - $s) * 1000).' ms');

    //             $sidebar_key = null;
    //             $broadcastPayload = null; // Store local reference for broadcasting
    //             $authUserbroadcastPayload = null;

    //             if ($message->group_id) {
    //                 $this->groupRepo->updateLastMessage($message->group_id, $message->id);
    //                 $groupId = $message->group_id;
    //                 $key = 'receiver_group_'.$groupId;
    //                 $sidebar_key = 'group_'.$message->group_id;

    //                 $authSidebarCache = SidebarCacheService::sidebarCache();
    //                 $authUserbroadcastPayload = $authSidebarCache->updateFields($sidebar_key, [
    //                     'last_message' => $message->message,
    //                     'last_message_date' => $message->created_at,
    //                 ]);

    //                 $receiverCache = SidebarCacheService::receiverCache();

    //                 if (! $receiverCache->hasKey($key)) {
    //                     $receiverPreview = $this->sidebarRepo->getGroupPreviewForId($authId, $groupId);
    //                     $broadcastPayload = $receiverCache->add($key, $receiverPreview);
    //                     // $broadcastPayload = $receiverPreview;
    //                 } else {
    //                     // Fetch before updating or make updateFields return the new values
    //                     $broadcastPayload = $receiverCache->updateFields($key, [
    //                         'last_message' => $message->message,
    //                         'last_message_date' => $message->created_at,
    //                     ]);
    //                     // Workaround if updateFields doesn't return value:
    //                     // Use the data we already know we put in there
    //                     // $broadcastPayload = $receiverCache->get()[$key] ?? null;
    //                 }

    //                 if ($broadcastPayload) {
    //                     broadcast(new SidebarUpdateOnGroupMessageCreate($broadcastPayload));
    //                 }

    //             } elseif ($message->conversation_id) {
    //                 $this->privateConversationRepo->updateLastMessage($message->conversation_id, $message->id);
    //                 $key = 'receiver_user_'.$receiverId;
    //                 $sidebar_key = 'user_'.$receiverId;

    //                 $authSidebarCache = SidebarCacheService::sidebarCache();
    //                 $authUserbroadcastPayload = $authSidebarCache->updateFields($sidebar_key, [
    //                     'last_message' => $message->message,
    //                     'last_message_date' => $message->created_at,
    //                 ]);

    //                 $receiverCache = SidebarCacheService::receiverCache();

    //                 if (! $receiverCache->hasKey($key)) {
    //                     $receiverPreview = $this->sidebarRepo->getPrivateConversationPreviewForId($receiverId, $message->conversation_id);
    //                     $broadcastPayload = $receiverCache->add($key, $receiverPreview);
    //                     // $broadcastPayload = $receiverPreview;
    //                 } else {
    //                     $broadcastPayload = $receiverCache->updateFields($key, [
    //                         'last_message' => $message->message,
    //                         'last_message_date' => $message->created_at,
    //                     ]);
    //                     // Avoid reading the whole cache string again if you can avoid it
    //                     // $broadcastPayload = $receiverCache->get()[$key] ?? null;
    //                 }

    //                 if ($broadcastPayload) {
    //                     $t = microtime(true);
    //                     broadcast(new SidebarUpdateOnPrivateMessageCreate($receiverId, $broadcastPayload));
    //                     logger('Sidebar broadcast: '.((microtime(true) - $t) * 1000).' ms');
    //                 }
    //             }
    //             $t = microtime(true);
    //             broadcast(new MessageCreated($message))->toOthers();
    //             logger('Message broadcast: '.((microtime(true) - $t) * 1000).' ms');

    //             return [
    //                 'message' => $message,
    //                 'authUserbroadcastPayload' => $authUserbroadcastPayload,
    //             ];
    //         });

    //     } catch (\Throwable $e) {

    //         // 3. Transaction failed → remove files
    //         foreach ($storedPaths as $path) {

    //             Storage::disk('public')->delete($path);
    //         }
    //         throw $e;
    //     }
    // }
    public function sendMessage(array $data): array
    {

        $storedPaths = [];

        try {
            $attachments = $data['attachments'] ?? [];
            unset($data['attachments']);

            $files = [];

            foreach ($attachments as $file) {
                $directory = 'attachments/'.Str::random(32);

                $path = $file->store($directory, 'public');

                $storedPaths[] = $path;

                $files[] = [
                    'name' => $file->getClientOriginalName(),
                    'mime' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                    'path' => $path,
                ];
            }

            // Explicitly inherit $storedPaths in case you need it inside or for clean reference
            $result = DB::transaction(function () use ($data, $files) {

                $authId = Auth::id();
                $data['sender_id'] = $authId;

                if ($data['room_type'] === 'user') {
                    if (empty($data['conversation_id'])) {
                        $conversation = $this->privateConversationRepo
                            ->createPrivateConversation(
                                $authId,
                                $data['room_id']
                            );

                        $data['conversation_id'] = $conversation->id;
                    }
                } else {
                    $data['group_id'] = $data['room_id'];
                }

                $receiverId = $data['room_type'] == 'user' ? $data['room_id'] : null;

                unset($data['room_type'], $data['room_id']);

                $step = microtime(true);

                $message = $this->messageRepo->createMessage($data);

                if (! empty($files)) {
                    $attachmentsData = [];

                    foreach ($files as $file) {
                        $attachmentsData[] = [
                            'message_id' => $message->id,
                            ...$file,
                        ];
                    }

                    $this->attachmentRepo->createAttachments($attachmentsData);
                }

                $message->load([
                    'sender:id,name,avatar',
                    'messageAttachments',
                ]);

                if ($message->conversation_id) {
                    $this->privateConversationRepo
                        ->updateLastMessage(
                            $message->conversation_id,
                            $message->id
                        );
                } else {
                    $this->groupRepo
                        ->updateLastMessage(
                            $message->group_id,
                            $message->id
                        );
                }

                $sidebar_key = null;
                $broadcastPayload = null;
                $authUserbroadcastPayload = null;

                if ($message->group_id) {
                    $groupId = $message->group_id;
                    $key = 'receiver_group_'.$groupId;
                    $sidebar_key = 'group_'.$message->group_id;

                    $authSidebarCache = SidebarCacheService::sidebarCache();
                    $authUserbroadcastPayload = $authSidebarCache->updateFields($sidebar_key, [
                        'last_message' => $message->message,
                        'last_message_date' => $message->created_at,
                    ]);

                    $receiverCache = SidebarCacheService::receiverCache();

                    if (! $receiverCache->hasKey($key)) {
                        $receiverPreview = $this->sidebarRepo->getGroupPreviewForId($authId, $groupId);
                        $broadcastPayload = $receiverCache->add($key, $receiverPreview);
                    } else {
                        $broadcastPayload = $receiverCache->updateFields($key, [
                            'last_message' => $message->message,
                            'last_message_date' => $message->created_at,
                        ]);
                    }
                } elseif ($message->conversation_id) {
                    $key = 'receiver_user_'.$receiverId;
                    $sidebar_key = 'user_'.$receiverId;

                    $authSidebarCache = SidebarCacheService::sidebarCache();
                    $authUserbroadcastPayload = $authSidebarCache->updateFields($sidebar_key, [
                        'last_message' => $message->message,
                        'last_message_date' => $message->created_at,
                    ]);

                    $receiverCache = SidebarCacheService::receiverCache();

                    if (! $receiverCache->hasKey($key)) {
                        $receiverPreview = $this->sidebarRepo->getPrivateConversationPreviewForId($receiverId, $message->conversation_id);
                        $broadcastPayload = $receiverCache->add($key, $receiverPreview);
                    } else {
                        $broadcastPayload = $receiverCache->updateFields($key, [
                            'last_message' => $message->message,
                            'last_message_date' => $message->created_at,
                        ]);
                    }
                }

                DB::afterCommit(function () use ($broadcastPayload, $message, $receiverId) {
                    if ($broadcastPayload) {
                        if ($message->group_id) {
                            broadcast(new SidebarUpdateOnGroupMessageCreate($broadcastPayload))->toOthers();
                        } elseif ($message->conversation_id) {
                            broadcast(new SidebarUpdateOnPrivateMessageCreate($receiverId, $broadcastPayload))->toOthers();
                        }
                    }
                });

                Log::info('1 Dispatching', [
                    'time' => microtime(true),
                ]);

                DB::afterCommit(function () use ($message) {
                    broadcast(new MessageCreated($message))->toOthers();
                });

                $response = [
                    'message' => $message,
                    'authUserbroadcastPayload' => $authUserbroadcastPayload,
                ];

                return $response;
            });

            return $result;

        } catch (\Throwable $e) {
            logger()->error('SendMessage failed! Cleaning up stored attachments.');
            logger()->error($e);

            // If the transaction failed, clean up any physically uploaded files
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }
    }

    public function deleteMessage(int $messageId): array
    {
        return DB::transaction(function () use ($messageId) {

            $message = $this->messageRepo->findMessage($messageId);
            $authId = Auth::id();
            $targetMessage = $message;
            $targetMessage->load([
                'sender:id,name,avatar',
                'messageAttachments',
            ]);
            $targetMessage = (new MessageResource($targetMessage))->resolve();
            // dd($targetMessage);
            $sidebar_key = null;
            $broadcastPayload = null;
            $authUserbroadcastPayload = null;

            if ($message->group_id && $this->groupRepo->isLastMessage($message->group_id, $message->id)) {
                $prevMessage = $this->messageRepo->getPreviousGroupMessage($message->group_id, $message->id);
                $this->groupRepo->updateLastMessage($message->group_id, $prevMessage?->id);

                $groupId = $message->group_id;
                $key = 'receiver_group_'.$groupId;
                $sidebar_key = 'group_'.$groupId;

                $authSidebarCache = SidebarCacheService::sidebarCache();
                $authUserbroadcastPayload = $authSidebarCache->updateFields($sidebar_key, [
                    'last_message' => $prevMessage?->message ?? null,
                    'last_message_date' => $prevMessage?->created_at ?? null,
                ]);

                $receiverCache = SidebarCacheService::receiverCache();
                if (! $receiverCache->hasKey($key)) {
                    $receiverPreview = $this->sidebarRepo->getGroupPreviewForId($authId, $groupId);
                    $broadcastPayload = $receiverCache->add($key, $receiverPreview);
                } else {
                    $broadcastPayload = $receiverCache->updateFields($key, [
                        'last_message' => $prevMessage?->message ?? null,
                        'last_message_date' => $prevMessage?->created_at ?? null,
                    ]);
                }

                DB::afterCommit(function () use ($broadcastPayload) {
                    broadcast(new SidebarUpdateOnGroupMessageDelete($broadcastPayload))->toOthers();
                });

            } elseif ($message->conversation_id && $this->privateConversationRepo->isLastMessage($message->conversation_id, $message->id)) {

                $prevMessage = $this->messageRepo->getPreviousConversationMessage($message->conversation_id, $message->id);
                $this->privateConversationRepo->updateLastMessage($message->conversation_id, $prevMessage?->id);

                $conversationId = $message->conversation_id;
                $receiverId = $this->privateConversationRepo->getOtherUserId($authId, $conversationId);
                // dd($conversationId);
                $key = 'receiver_user_'.$receiverId;
                $sidebar_key = 'user_'.$receiverId;
                $authSidebarCache = SidebarCacheService::sidebarCache();
                $authUserbroadcastPayload = $authSidebarCache->updateFields($sidebar_key, [
                    'last_message' => $prevMessage?->message ?? null,
                    'last_message_date' => $prevMessage?->created_at ?? null,
                ]);

                $receiverCache = SidebarCacheService::receiverCache();

                if (! $receiverCache->hasKey($key)) {
                    $receiverPreview = $this->sidebarRepo->getPrivateConversationPreviewForId($receiverId, $message->conversation_id);
                    $broadcastPayload = $receiverCache->add($key, $receiverPreview);
                } else {
                    $broadcastPayload = $receiverCache->updateFields($key, [
                        'last_message' => $prevMessage?->message ?? null,
                        'last_message_date' => $prevMessage?->created_at ?? null,
                    ]);
                }

                // dd($authUserbroadcastPayload,$broadcastPayload);

                DB::afterCommit(function () use ($broadcastPayload, $receiverId) {
                    broadcast(new SidebarUpdateOnPrivateMessageDelete($receiverId, $broadcastPayload))->toOthers();
                });

            }

            $paths = $this->attachmentRepo->getAllAttachmentPathsForMessage($message->id);
            $this->attachmentRepo->deleteAttachments($message->id);
            $this->messageRepo->deleteMessage($message->id);

            // dd($targetMessage);
            DB::afterCommit(function () use ($targetMessage) {
                broadcast(new MessageDeleted($targetMessage))->toOthers();
            });
            DB::afterCommit(function () use ($paths) {
                DeleteAttachmentFilesJob::dispatch($paths);
            });
            // dd($authUserbroadcastPayload, $broadcastPayload, $targetMessage);

            return [
                // 'messageId' => $messageId,
                'authUserbroadcastPayload' => $authUserbroadcastPayload,
            ];

        });
    }

    public function getPrivateConversationMessages(int $conversationId, int $perPage = 50): CursorPaginator
    {
        return $this->messageRepo->getPrivateMessages($conversationId, $perPage);
    }

    public function getGroupMessages(int $groupId, int $perPage = 50): CursorPaginator
    {
        return $this->messageRepo->getGroupMessages($groupId, $perPage);
    }

    public function getOlderMessages(string $roomType, int $roomId, int $perPage = 50, ?string $cursorStr = null): CursorPaginator
    {
        $authId = Auth::id();
        if ($roomType === 'user') {
            $conversation = $this->privateConversationRepo->findBetweenUsers($authId, $roomId);

            return $this->messageRepo->getPrivateMessages($conversation->id, $perPage, $cursorStr);
        } else {
            return $this->messageRepo->getGroupMessages($roomId, $perPage, $cursorStr);
        }

    }
}
