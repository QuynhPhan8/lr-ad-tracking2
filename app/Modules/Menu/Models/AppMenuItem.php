<?php
namespace App\Modules\Menu\Models;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class AppMenuItem
{
    public string $name = '';
    public string $title = '';
    public string $url = '';
    public string $icon = '';
    public string $target = '';
    public string $class = '';
    public int $order = 0;
    public bool $isActive = false;
    public bool $nolink = false;
    public bool $inertia = true;

    public array $children = [];

    private array $permissions = [];
    private array $activePatterns = [];
    private ?self $parent = null;

    public function __construct(string $title, string $url = '', string $icon = '')
    {
        $this->title = $title;
        $this->url = $url;
        $this->icon = $icon;
        $this->name = Str::slug($title);
    }

    public static function make(string $title, string $url = '', string $icon = ''): self
    {
        return new static($title, $url, $icon);
    }

    /**
     * @param AppMenuItem[] $items
     * @return self
     */
    public function addItems(array $items): self
    {
        foreach ($items as $item) {
            $item->parent = $this;
        }

        $this->children = array_merge($this->children, $items);

        return $this;
    }

    public function addItem(self $item): self
    {
        $item->parent = $this;
        $this->children[] = $item;

        return $this;
    }

    public function setActive()
    {
        /**
         * set active cho children trước vì nếu children có active thì item này cũng active
         * -> nếu item active rồi thì không cần check tiếp
         */

        if ($this->hasChildren()) {
            foreach ($this->children as $child) {
                $child->setActive();
            }
        }

        if ($this->isActive) {
            $this->setParentActive();

            return;
        }

        $isActive = false;

        // check is active theo url
        if (filled($this->url)) {
            $path = ltrim(parse_url($this->url, PHP_URL_PATH) ?? '', '/');
            $isActive = request()->is($path);
        }

        // check is active theo patterns
        if (!$isActive && !empty($this->activePatterns)) {
            foreach ($this->activePatterns as $pattern) {
                if (request()->is($pattern)) {
                    $isActive = true;
                    break;
                }
            }
        }

        $this->isActive = $isActive;
        $this->setParentActive();
    }

    private function setParentActive()
    {
        if ($this->isActive && $this->parent) {
            $this->parent->isActive = true;
        }
    }

    public function hasChildren()
    {
        return count($this->children) > 0;
    }

    public function link()
    {
        if (blank($this->url)) {
            $this->nolink = true;
        }

        return $this->url ?: 'javascript:;';
    }

    public function checkPermission($user)
    {
        $allow = false;

        if (empty($this->permissions)) {
            return true;
        }

        foreach ($this->permissions as $permission) {
            if ($user->hasPermission($permission)) {
                $allow = true;
                break;
            }
        }

        return $allow;
    }

    /*=============================================
    =            Setters            =
    =============================================*/

    public function name(string $value = ''): self
    {
        $this->name = $value;
        return $this;
    }

    public function title(string $value = ''): self
    {
        $this->title = $value;
        return $this;
    }

    public function url(string $value = ''): self
    {
        $this->url = $value;
        return $this;
    }

    public function icon(string $value = ''): self
    {
        $this->icon = $value;
        return $this;
    }

    public function target(string $value = ''): self
    {
        $this->target = $value;
        return $this;
    }

    public function order(int $value = 0): self
    {
        $this->order = $value;
        return $this;
    }

    public function active(): self
    {
        $this->isActive = true;
        return $this;
    }

    public function inactive(): self
    {
        $this->isActive = false;
        return $this;
    }

    public function class(string $value = ''): self
    {
        $this->class = $value;
        return $this;
    }

    public function nolink(): self
    {
        $this->nolink = true;
        return $this;
    }

    public function inertia(): self
    {
        $this->inertia = true;
        return $this;
    }

    public function native(): self
    {
        $this->inertia = false;
        return $this;
    }

    public function permissions(array|string $value)
    {
        $this->permissions = Arr::wrap($value);
        return $this;
    }

    public function activePatterns(array|string $value)
    {
        $this->activePatterns = Arr::wrap($value);
        return $this;
    }

}