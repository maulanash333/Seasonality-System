@extends('absensi.admin.layouts.admin')
@section('title', 'Absensi')
@section('page-title', 'Data Absensi Bulanan')

@section('content')
<div x-data="attendanceCalendar()" x-init="loadData()">
    {{-- Actions --}}
    <div class="flex-between mb-4">
        <p class="text-sm text-muted" x-text="`Menampilkan data ${employees.length} karyawan`"></p>
        <div class="flex gap-2">
            <a :href="`{{ route('absensi.admin.export.excel') }}?month=${month}&year=${year}`" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel"></i> Excel
            </a>
            <a :href="`{{ route('absensi.admin.export.csv') }}?month=${month}&year=${year}`" class="btn btn-outline btn-sm">
                <i class="fas fa-file-csv"></i> CSV
            </a>
        </div>
    </div>

    {{-- Month Navigation --}}
    <div class="nav-month">
        <button @click="prevMonth()"><i class="fas fa-chevron-left"></i></button>
        <h3 class="month-title" x-text="monthName + ' ' + year"></h3>
        <button @click="nextMonth()"><i class="fas fa-chevron-right"></i></button>
    </div>

    {{-- Calendar Grid --}}
    <div class="card">
        <div class="month-grid">
            <table>
                <thead>
                    <tr>
                        <th style="min-width:140px">Karyawan</th>
                        <template x-for="day in daysInMonth" :key="day">
                            <th style="width:28px" :class="isWeekend(day) ? 'opacity-50' : ''" x-text="day"></th>
                        </template>
                        <th style="width:40px">∑</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="emp in employees" :key="emp.id">
                        <tr>
                            <td x-text="emp.name"></td>
                            <template x-for="day in daysInMonth" :key="day">
                                <td>
                                    <template x-if="isWeekend(day)">
                                        <span class="dot-weekend"></span>
                                    </template>
                                    <template x-if="!isWeekend(day) && hasAttendance(emp.id, day)">
                                        <span class="dot-present" :title="getAttendance(emp.id, day).time_in"></span>
                                    </template>
                                    <template x-if="!isWeekend(day) && !hasAttendance(emp.id, day) && isFutureDay(day)">
                                        <span class="dot-future"></span>
                                    </template>
                                    <template x-if="!isWeekend(day) && !hasAttendance(emp.id, day) && !isFutureDay(day)">
                                        <span class="dot-absent"></span>
                                    </template>
                                </td>
                            </template>
                            <td style="font-weight:700" x-text="employeeTotal(emp.id)"></td>
                        </tr>
                    </template>
                    <tr x-show="employees.length === 0">
                        <td :colspan="daysInMonth + 2" style="text-align:center;padding:40px;color:var(--text-muted)">Belum ada data karyawan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Legend --}}
    <div class="flex gap-4 mt-4" style="display:flex;gap:16px;margin-top:16px">
        <div class="flex gap-2" style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text-muted)">
            <span class="dot-present" style="width:14px;height:14px"></span> Hadir
        </div>
        <div class="flex gap-2" style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text-muted)">
            <span class="dot-absent" style="width:14px;height:14px"></span> Tidak Hadir
        </div>
        <div class="flex gap-2" style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text-muted)">
            <span class="dot-weekend" style="width:14px;height:14px"></span> Akhir Pekan
        </div>
        <div class="flex gap-2" style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text-muted)">
            <span class="dot-future" style="width:14px;height:14px;border:1px solid var(--border);border-radius:50%"></span> Belum tiba
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function attendanceCalendar() {
        return {
            month: {{ $month }},
            year: {{ $year }},
            daysInMonth: {{ $daysInMonth }},
            monthName: '',
            employees: [],
            attendances: [],

            isWeekend(day) {
                const d = new Date(this.year, this.month - 1, day);
                return d.getDay() === 0 || d.getDay() === 6;
            },

            isFutureDay(day) {
                const today = new Date();
                const d = new Date(this.year, this.month - 1, day);
                d.setHours(23, 59, 59, 999);
                return d > today;
            },

            hasAttendance(empId, day) {
                return this.getAttendance(empId, day) !== null;
            },

            getAttendance(empId, day) {
                const dateStr = `${this.year}-${String(this.month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                return this.attendances.find(a => a.employee_id === empId && a.date === dateStr) || null;
            },

            employeeTotal(empId) {
                const monthStr = `${this.year}-${String(this.month).padStart(2, '0')}`;
                return this.attendances.filter(a => a.employee_id === empId && a.date.startsWith(monthStr)).length;
            },

            async loadData() {
                const url = `{{ route('absensi.admin.attendance.data') }}?month=${this.month}&year=${this.year}`;
                const response = await fetch(url);
                const data = await response.json();
                this.employees = data.employees;
                this.attendances = data.attendances;
                this.daysInMonth = data.daysInMonth;
                this.monthName = data.monthName;
            },

            prevMonth() {
                if (this.month === 1) { this.month = 12; this.year--; }
                else { this.month--; }
                this.loadData();
            },

            nextMonth() {
                if (this.month === 12) { this.month = 1; this.year++; }
                else { this.month++; }
                this.loadData();
            },
        };
    }
</script>
@endpush
