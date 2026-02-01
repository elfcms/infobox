<?php

namespace Elfcms\Infobox\View\Components;

use Elfcms\Infobox\Services\InfoboxService;
use Illuminate\Support\Facades\View;
use Illuminate\View\Component;

class Categories extends Component
{
    public $infobox, $theme, $params;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($infobox, $theme='default', $params = [])
    {
        $service = app(InfoboxService::class);
        $infobox = $service->getGroupedModels($infobox);
        $this->infobox = $infobox;
        $this->theme = $theme;
        $this->params = $params;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        if (View::exists('components.infobox.categories.' . $this->theme)) {
            return view('components.infobox.categories.' . $this->theme);
        }
        if (View::exists('infobox.components.categories.' . $this->theme)) {
            return view('infobox.components.categories.' . $this->theme);
        }
        if (View::exists('infobox::components.categories.' . $this->theme)) {
            return view('infobox::components.categories.' . $this->theme);
        }
        if (View::exists('elfcms.components.infobox.categories.' . $this->theme)) {
            return view('elfcms.components.infobox.categories.' . $this->theme);
        }
        if (View::exists('elfcms.infobox.components.categories.' . $this->theme)) {
            return view('elfcms.infobox.components.categories.' . $this->theme);
        }
        if (View::exists('elfcms.modules.infobox.components.categories.' . $this->theme)) {
            return view('elfcms.modules.infobox.components.categories.' . $this->theme);
        }
        if (View::exists('elfcms::infobox.components.categories.' . $this->theme)) {
            return view('elfcms::infobox.components.categories.' . $this->theme);
        }
        if (View::exists($this->theme)) {
            return view($this->theme);
        }
        return null;
    }
}
