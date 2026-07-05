<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Group extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description','avatar' ,'owner_id','last_message_id'];

    public function members()
    {
        return $this->belongsToMany(User::class, 'group_user')
        ->withPivot(['role', 'can_send_messages'])
        ->withTimestamps();
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class,'owner_id');
    }
    public function admins()
    {
         return $this->belongsToMany(User::class,'group_user')
         ->withPivot(['role', 'can_send_messages'])
         ->wherePivot('role', 'admin');
    }

    public function lastMessage(){
        return $this->belongsTo(Message::class, 'last_message_id')
        ->select(['id', 'group_id', 'message', 'created_at']);
    }
    public function blockedUsers(){
        return $this->belongsToMany(User::class,'group_user')
        ->withPivot(['role', 'can_send_messages'])
        ->wherePivot('can_send_messages',false);
    }

    // public function authUser()
    // {
    //     return $this->belongsTo(User::class , 'group_user')
    //     ->where('user_id',Auth::id());
    // }


    

















    // public static function getGroupsForAuthUser(User $authUser)
    // {
    //     $query = Group::select([
    //         'groups.*',
    //         'messages.message as last_message',
    //         'messages.created_at as last_message_date',
    //     ])
    //         ->join('group_user', 'group_user.group_id', '=', 'groups.id')
    //         ->leftJoin('messages', 'messages.id', '=', 'groups.last_message_id')
    //         ->where('group_user.user_id', $authUser->id)
    //         ->orderBy('messages.created_at', 'desc')
    //         ->orderBy('groups.name');

    //     return $query->get();
    // }

    // public function toConversationArray()
    // {
    //     return [
    //         'id' => $this->id,
    //         'name' => $this->name,
    //         'is_group' => true,
    //         'description'=> $this->description,
    //         'is_user' => false,
    //         'owner_id' => (bool) $this->owner_id,
    //         'users' => $this->users,
    //         'user_ids' => $this->pluck('id'),
    //         'created_at' => $this->created_at,
    //         'updated_at' => $this->updated_at,
    //         'last_message' => $this->last_message,
    //         'last_message_date' => Carbon::parse($this->last_message_date)
    //             ->utc()
    //             ->toISOString(),
    //     ];

    // }

    // public static function updateConversationWithMessage($groupId, Message $message)
    // {

    //     return self::updateOrCreate(
    //         ['id' => $groupId],
    //         ['last_message_id' => $message->id]
    //     );

    // }
}
