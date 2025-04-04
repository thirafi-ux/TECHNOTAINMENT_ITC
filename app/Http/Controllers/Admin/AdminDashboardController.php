<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Competition;
use App\Models\Event;
use App\Models\MediaPartner;
use App\Models\Sponsor;
use App\Models\Timeline;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get counts from your database
        $eventCount = Event::count();
        $competitionCount = Competition::count();
        $achievementCount = Achievement::count();
        $sponsorCount = Sponsor::count();
        $mediaPartnerCount = MediaPartner::count();
        $timelineCount = Timeline::count();

        // Calculate total for percentage calculation
        $total = $eventCount + $competitionCount + $achievementCount +
            $sponsorCount + $mediaPartnerCount + $timelineCount;

        // Calculate percentages (avoid division by zero)
        $eventPercentage = $total > 0 ? round(($eventCount / $total) * 100) : 0;
        $competitionPercentage = $total > 0 ? round(($competitionCount / $total) * 100) : 0;
        $achievementPercentage = $total > 0 ? round(($achievementCount / $total) * 100) : 0;
        $sponsorPercentage = $total > 0 ? round(($sponsorCount / $total) * 100) : 0;
        $mediaPartnerPercentage = $total > 0 ? round(($mediaPartnerCount / $total) * 100) : 0;
        $timelinePercentage = $total > 0 ? round(($timelineCount / $total) * 100) : 0;

        // Create menu array with percentages and counts
        $menu = [
            [
                'icon' => 'components.icons.dashboard',
                'name' => 'Dashboard',
                'link' => route('dashboard'),
            ],
            [
                'icon' => 'components.icons.event',
                'name' => 'Events',
                'link' => route('events.index'),
            ],
            [
                'icon' => 'components.icons.competition',
                'name' => 'Competitions',
                'link' => route('competitions.index'),
            ],
            [
                'icon' => 'components.icons.achievement',
                'name' => 'Achievements',
                'link' => route('achievements.index'),
            ],
            [
                'icon' => 'components.icons.sponsor',
                'name' => 'Sponsors',
                'link' => route('sponsors.index'),
            ],
            [
                'icon' => 'components.icons.medpart',
                'name' => 'Media Partners',
                'link' => route('media-partners.index'),
            ],
            [
                'icon' => 'components.icons.timeline',
                'name' => 'Timelines',
                'link' => route('timelines.index'),
            ],
            [
                'icon' => 'components.icons.team',
                'name' => 'teams',
                'link' => route('teams.index'),
            ],
        ];

        // Create stats array for the dashboard
        $stats = [
            [
                'icon' => 'components.icons.event',
                'title' => 'Total Events',
                'value' => $eventCount,
                'trend' => ($eventPercentage > 0 ? '+' : '') . $eventPercentage . '%',
                'trend_up' => $eventPercentage >= 0,
                'colors' => [
                    'bg-50' => 'bg-blue-50',
                    'bg-100' => 'bg-blue-100',
                    'text-600' => 'text-blue-600',
                    'border-100' => 'border-blue-100',
                    'bg-up' => 'bg-blue-500',
                    'bg-down' => 'bg-blue-300',
                ],
                'percentage' => $eventPercentage,
            ],
            [
                'icon' => 'components.icons.competition',
                'title' => 'Competitions',
                'value' => $competitionCount,
                'trend' => ($competitionPercentage > 0 ? '+' : '') . $competitionPercentage . '%',
                'trend_up' => $competitionPercentage >= 0,
                'colors' => [
                    'bg-50' => 'bg-purple-50',
                    'bg-100' => 'bg-purple-100',
                    'text-600' => 'text-purple-600',
                    'border-100' => 'border-purple-100',
                    'bg-up' => 'bg-purple-500',
                    'bg-down' => 'bg-purple-300',
                ],
                'percentage' => $competitionPercentage,
            ],
            [
                'icon' => 'components.icons.achievement',
                'title' => 'Achievements',
                'value' => $achievementCount,
                'trend' => ($achievementPercentage > 0 ? '+' : '') . $achievementPercentage . '%',
                'trend_up' => $achievementPercentage >= 0,
                'colors' => [
                    'bg-50' => 'bg-green-50',
                    'bg-100' => 'bg-green-100',
                    'text-600' => 'text-green-600',
                    'border-100' => 'border-green-100',
                    'bg-up' => 'bg-green-500',
                    'bg-down' => 'bg-green-300',
                ],
                'percentage' => $achievementPercentage,
            ],
            [
                'icon' => 'components.icons.sponsor',
                'title' => 'Sponsors',
                'value' => $sponsorCount,
                'trend' => ($sponsorPercentage > 0 ? '+' : '') . $sponsorPercentage . '%',
                'trend_up' => $sponsorPercentage >= 0,
                'colors' => [
                    'bg-50' => 'bg-red-50',
                    'bg-100' => 'bg-red-100',
                    'text-600' => 'text-red-600',
                    'border-100' => 'border-red-100',
                    'bg-up' => 'bg-red-500',
                    'bg-down' => 'bg-red-300',
                ],
                'percentage' => $sponsorPercentage,
            ],
            [
                'icon' => 'components.icons.medpart',
                'title' => 'Media Partners',
                'value' => $mediaPartnerCount,
                'trend' => ($mediaPartnerPercentage > 0 ? '+' : '') . $mediaPartnerPercentage . '%',
                'trend_up' => $mediaPartnerPercentage >= 0,
                'colors' => [
                    'bg-50' => 'bg-yellow-50',
                    'bg-100' => 'bg-yellow-100',
                    'text-600' => 'text-yellow-600',
                    'border-100' => 'border-yellow-100',
                    'bg-up' => 'bg-yellow-500',
                    'bg-down' => 'bg-yellow-300',
                ],
                'percentage' => $mediaPartnerPercentage,
            ],
        ];

        return view('admin.dashboard', compact('menu', 'stats'));
    }
}
