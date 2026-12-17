<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCalendarEventRequest;
use App\Models\Assignment;
use App\Models\AttendanceSession;
use App\Models\CalendarEvent;
use App\Models\CourseClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $month = $request->string('month')->toString();
        $month = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) ? $month : now()->format('Y-m');
        $start = \Illuminate\Support\Carbon::parse($month.'-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $classIds = $this->visibleClassIds($user);

        $events = CalendarEvent::query()
            ->with(['courseClass.course', 'creator'])
            ->where(function ($query) use ($classIds) {
                $query->whereNull('course_class_id');
                if ($classIds !== []) {
                    $query->orWhereIn('course_class_id', $classIds);
                }
            })
            ->where('starts_at', '<=', $end)
            ->where(function ($query) use ($start) {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', $start);
            })
            ->orderBy('starts_at')
            ->get()
            ->map(fn (CalendarEvent $event) => [
                'key' => 'event-'.$event->id,
                'type' => $event->type,
                'title' => $event->title,
                'description' => $event->description,
                'starts_at' => $event->starts_at,
                'ends_at' => $event->ends_at,
                'class' => $event->courseClass,
                'editable' => Gate::allows('update', $event),
                'event' => $event,
            ]);

        if ($classIds !== []) {
            foreach (Assignment::query()->with('courseClass.course')->whereIn('course_class_id', $classIds)->whereBetween('due_at', [$start, $end])->get() as $assignment) {
                $events->push([
                    'key' => 'assignment-'.$assignment->id,
                    'type' => 'tugas',
                    'title' => 'Deadline: '.$assignment->title,
                    'description' => null,
                    'starts_at' => $assignment->due_at,
                    'ends_at' => null,
                    'class' => $assignment->courseClass,
                    'editable' => false,
                    'event' => null,
                ]);
            }

            foreach (AttendanceSession::query()->with('courseClass.course')->whereIn('course_class_id', $classIds)->whereBetween('opened_at', [$start, $end])->get() as $session) {
                $events->push([
                    'key' => 'attendance-'.$session->id,
                    'type' => 'presensi',
                    'title' => 'Presensi: '.$session->title,
                    'description' => $session->closed_at ? 'Ditutup '.$session->closed_at->format('H:i') : 'Sedang dibuka',
                    'starts_at' => $session->opened_at,
                    'ends_at' => $session->closed_at,
                    'class' => $session->courseClass,
                    'editable' => false,
                    'event' => null,
                ]);
            }
        }

        $events = $events->sortBy('starts_at')->values();
        $today = $events->filter(fn (array $item) => $item['starts_at']->isToday())->values();
        $classes = $this->creatableClasses($user);

        return view('calendar.index', [
            'month' => $start,
            'events' => $events,
            'today' => $today,
            'canCreate' => $user->hasRole('admin') || $classes->isNotEmpty(),
            'classes' => $classes,
        ]);
    }

    public function create()
    {
        $classes = $this->creatableClasses(request()->user());
        Gate::authorize('create', [CalendarEvent::class, $classes->first()]);

        return view('calendar.create', ['classes' => $classes]);
    }

    public function store(StoreCalendarEventRequest $request)
    {
        $data = $request->validated();
        $class = $data['course_class_id'] ? CourseClass::findOrFail($data['course_class_id']) : null;
        Gate::authorize('create', [CalendarEvent::class, $class]);

        if (! $request->user()->hasRole('admin')) {
            $data['type'] = 'perkuliahan';
        }

        CalendarEvent::create($data + ['created_by' => $request->user()->id]);

        return redirect()->route('calendar.index')->with('status', 'Kegiatan ditambahkan.');
    }

    public function edit(CalendarEvent $event)
    {
        Gate::authorize('update', $event);

        return view('calendar.edit', [
            'event' => $event,
            'classes' => $this->creatableClasses(request()->user()),
        ]);
    }

    public function update(StoreCalendarEventRequest $request, CalendarEvent $event)
    {
        Gate::authorize('update', $event);

        $data = $request->validated();
        if (! $request->user()->hasRole('admin')) {
            $data['type'] = $event->type;
            $data['course_class_id'] = $event->course_class_id;
        }

        $event->update($data);

        return redirect()->route('calendar.index')->with('status', 'Kegiatan diperbarui.');
    }

    public function destroy(CalendarEvent $event)
    {
        Gate::authorize('delete', $event);
        $event->delete();

        return redirect()->route('calendar.index')->with('status', 'Kegiatan dihapus.');
    }

    private function visibleClassIds($user): array
    {
        if ($user->hasRole('admin')) {
            return CourseClass::pluck('id')->all();
        }

        if ($user->hasRole('dosen')) {
            return CourseClass::where('lecturer_id', $user->id)->pluck('id')->all();
        }

        return $user->classes()->pluck('course_classes.id')->all();
    }

    private function creatableClasses($user)
    {
        if ($user->hasRole('admin')) {
            return CourseClass::with('course')->get();
        }

        if ($user->hasRole('dosen')) {
            return CourseClass::with('course')->where('lecturer_id', $user->id)->get();
        }

        return collect();
    }
}
