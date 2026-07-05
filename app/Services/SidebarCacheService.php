<?php


namespace App\Services;

use App\Http\Resources\ConversationPreviewResource;
use App\Models\ConversationPreview;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SidebarCacheService
{
    // Local runtime cache for the current request lifecycle
    protected ?array $runtimeCache = null;
    
    protected function __construct(
        protected string $cacheKey,
        protected bool $receiver = false,
    ) {}

    public static function sidebarCache(): static
    {
        return new static('sidebar_'.Auth::id(), false);
    }

    public static function receiverCache(): static
    {
        return new static('receivers_'.Auth::id(), true);
    }

    public function has(): bool
    {
        return $this->runtimeCache !== null || Cache::has($this->cacheKey);
    }

    public function get(): array
    {
        if ($this->runtimeCache === null) {
            $this->runtimeCache = Cache::get($this->cacheKey, []);
        }

        return $this->runtimeCache;
    }

    public function hasKey(string $key): bool
    {
        return isset($this->get()[$key]);
    }

    /**
     // Helper to keep both local state and external store synchronized
     */
    protected function persist(array $data): void
    {
        $this->runtimeCache = $data;
        Cache::forever($this->cacheKey, $data);
    }

    public function remember(Collection $previews): array
    {
        $sidebar = $this->build($previews);
        $this->persist($sidebar);

        return $sidebar;
    }

    protected function build(Collection $previews): array
    {
        $items = [];
        $prefix = $this->receiver ? 'receiver_' : '';

        foreach ($previews as $preview) {
            $key = $prefix.$this->makeKey($preview);
            $items[$key] = (new ConversationPreviewResource($preview))->resolve();
        }

        return $items;
    }

    public function update(string $key, mixed $preview): array
    {
        $sidebar = $this->get();
        $sidebar[$key] = (new ConversationPreviewResource($preview))->resolve();

        $this->persist($sidebar);

        return $sidebar[$key];
    }

    public function updateFields(string $key, array $fields): array
    {
        $sidebar = $this->get();

        if (! isset($sidebar[$key])) {
            return $sidebar;
        }

        foreach ($fields as $field => $value) {
            $sidebar[$key][$field] = $value;
        }

        $this->persist($sidebar);

        return $sidebar[$key];
    }

    public function add(string $key, mixed $preview): array
    {
        $sidebar = $this->get();
        $sidebar[$key] = (new ConversationPreviewResource($preview))->resolve();

        $this->persist($sidebar);

        return $sidebar[$key];
    }

    public function remove(string $key): array
    {
        $sidebar = $this->get();
        unset($sidebar[$key]);

        $this->persist($sidebar);

        return $sidebar;
    }

    public function forget(): void
    {
        $this->runtimeCache = null;
        Cache::forget($this->cacheKey);
    }

    protected function makeKey(ConversationPreview $preview): string
    {
        if ($preview->type === 'group') {
            return 'group_'.$preview->group_id;
        }

        $targetUser = $preview->conversation->user1->id === $preview->user_id
            ? $preview->conversation->user2
            : $preview->conversation->user1;

        return 'user_'.$targetUser->id;
    }
}
