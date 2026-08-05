<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalTasks = Note::count();
        $pendingTasks = Note::where('status', 'pending')->count();
        $inProgressTasks = Note::where('status', 'in_progress')->count();
        $completedTasks = Note::where('status', 'done')->count();
        $overdueTasks = Note::where('status', '!=', 'done')
            ->whereDate('due_date', '<', today())
            ->count();
        $completionPercentage = $totalTasks > 0
            ? (int) round(($completedTasks / $totalTasks) * 100)
            : 0;

        $recentTasks = Note::with(['assignee', 'creator'])
            ->orderByRaw("CASE status WHEN 'in_progress' THEN 1 WHEN 'pending' THEN 2 ELSE 3 END")
            ->orderByRaw('due_date IS NULL, due_date ASC')
            ->latest('updated_at')
            ->limit(8)
            ->get();

        $userWorkloads = User::withCount([
            'assignedTasks',
            'assignedTasks as completed_tasks_count' => fn ($query) => $query->where('status', 'done'),
        ])->whereHas('assignedTasks')
            ->orderByDesc('assigned_tasks_count')
            ->limit(6)
            ->get();

        return view('dashboard', compact(
            'totalTasks', 'pendingTasks', 'inProgressTasks', 'completedTasks',
            'overdueTasks', 'completionPercentage', 'recentTasks', 'userWorkloads',
        ));
    }
}
