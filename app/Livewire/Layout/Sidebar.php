<?php
// app/Livewire/Layout/Sidebar.php

namespace App\Livewire\Layout;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Sidebar extends Component
{
    public $collapsed = false;
    
    // Navigation items for the church website
    public $navigationItems = [
        [
            'title' => 'Dashboard',
            'route' => 'dashboard',
            'icon' => 'fas fa-home',
            'active' => false,
        ],
        [
            'title' => 'Home',
            'route' => 'home',
            'icon' => 'fas fa-church',
            'active' => false,
        ],
        [
            'title' => 'About Us',
            'route' => 'about',
            'icon' => 'fas fa-info-circle',
            'active' => false,
        ],
        [
            'title' => 'Sermons',
            'route' => 'sermons',
            'icon' => 'fas fa-podcast',
            'active' => false,
        ],
        [
            'title' => 'Events',
            'route' => 'events',
            'icon' => 'fas fa-calendar-alt',
            'active' => false,
        ],
        [
            'title' => 'Ministries',
            'route' => 'ministries',
            'icon' => 'fas fa-users',
            'active' => false,
            'submenu' => [
                ['title' => 'Children', 'route' => 'ministries.children'],
                ['title' => 'Youth', 'route' => 'ministries.youth'],
                ['title' => 'Women', 'route' => 'ministries.women'],
                ['title' => 'Men', 'route' => 'ministries.men'],
            ]
        ],
        [
            'title' => 'Give',
            'route' => 'give',
            'icon' => 'fas fa-donate',
            'active' => false,
        ],
        [
            'title' => 'Contact',
            'route' => 'contact',
            'icon' => 'fas fa-envelope',
            'active' => false,
        ],
        [
            'title' => 'Gallery',
            'route' => 'gallery',
            'icon' => 'fas fa-images',
            'active' => false,
        ],
        [
            'title' => 'Prayer Requests',
            'route' => 'prayer-requests',
            'icon' => 'fas fa-pray',
            'active' => false,
        ],
    ];

    public $adminNavigationItems = [
        [
            'title' => 'Admin Dashboard',
            'route' => 'admin.dashboard',
            'icon' => 'fas fa-cog',
            'active' => false,
        ],
        [
            'title' => 'Manage Events',
            'route' => 'admin.events',
            'icon' => 'fas fa-calendar',
            'active' => false,
        ],
        [
            'title' => 'Manage Sermons',
            'route' => 'admin.sermons',
            'icon' => 'fas fa-microphone',
            'active' => false,
        ],
        [
            'title' => 'Manage Users',
            'route' => 'admin.users',
            'icon' => 'fas fa-user-friends',
            'active' => false,
        ],
    ];

    // Track open submenus
    public $openSubmenus = [];

    public function mount($collapsed = false)
    {
        $this->collapsed = filter_var($collapsed, FILTER_VALIDATE_BOOLEAN);
        $this->setActiveRoute();
    }

    private function setActiveRoute()
    {
        $currentRoute = request()->route()->getName();
        
        foreach ($this->navigationItems as $index => &$item) {
            $item['active'] = $currentRoute === $item['route'] || 
                             (isset($item['submenu']) && collect($item['submenu'])->contains(function($sub) use ($currentRoute) {
                                 return $sub['route'] === $currentRoute;
                             }));
            
            // If any submenu item is active, open the parent
            if (isset($item['submenu']) && $item['active']) {
                $this->openSubmenus[$index] = true;
            }
        }
        
        foreach ($this->adminNavigationItems as &$item) {
            $item['active'] = $currentRoute === $item['route'];
        }
    }

    public function toggleSubmenu($index)
    {
        if (isset($this->openSubmenus[$index])) {
            unset($this->openSubmenus[$index]);
        } else {
            $this->openSubmenus[$index] = true;
        }
    }

    public function render()
    {
        return view('livewire.layout.sidebar', [
            'isAdmin' => Auth::check() && (Auth::user()->is_admin ?? false),
        ]);
    }
}