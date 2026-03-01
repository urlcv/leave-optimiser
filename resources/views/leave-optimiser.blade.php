{{--
  Leave Optimiser — fully client-side Alpine.js tool.
--}}
<div x-data="leaveOptimiser()" x-init="rebuild()" class="space-y-6">

    {{-- Controls --}}
    <div class="flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1 uppercase tracking-wide">Country / Region</label>
            <select x-model="country" @change="selectedAL = []; rebuild()"
                class="border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-sm bg-white focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <option value="england">England & Wales</option>
                <option value="scotland">Scotland</option>
                <option value="northern-ireland">Northern Ireland</option>
                <option value="ireland">Republic of Ireland</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1 uppercase tracking-wide">Year</label>
            <select x-model.number="year" @change="selectedAL = []; rebuild()"
                class="border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-sm bg-white focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <option value="2026">2026</option>
                <option value="2027">2027</option>
                <option value="2028">2028</option>
            </select>
        </div>
        <div class="flex items-end">
            <button @click="selectedAL = []" x-show="selectedAL.length > 0"
                class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-600 hover:bg-gray-50 transition-colors">
                Clear selection
            </button>
        </div>
    </div>

    {{-- Stats bar --}}
    <div class="grid grid-cols-3 gap-3">
        <div class="bg-white border border-gray-200 rounded-xl p-3 text-center">
            <div class="text-2xl font-bold text-blue-700 tabular-nums" x-text="selectedAL.length"></div>
            <div class="text-xs text-gray-500 mt-0.5">Days AL used</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-3 text-center">
            <div class="text-2xl font-bold text-green-700 tabular-nums" x-text="computeTotalDaysOff()"></div>
            <div class="text-xs text-gray-500 mt-0.5">Total days off</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-3 text-center">
            <div class="text-2xl font-bold tabular-nums"
                :class="computeEfficiency() >= 3 ? 'text-green-700' : computeEfficiency() >= 2 ? 'text-amber-600' : 'text-gray-500'"
                x-text="selectedAL.length > 0 ? computeEfficiency() + '×' : '—'"></div>
            <div class="text-xs text-gray-500 mt-0.5">Efficiency</div>
        </div>
    </div>

    {{-- Best opportunities --}}
    <div>
        <h3 class="text-sm font-semibold text-gray-700 mb-3">Best opportunities</h3>
        <div class="space-y-2">
            <template x-for="opp in opportunities" :key="opp.id">
                <div class="bg-white border border-gray-200 rounded-xl p-4 flex flex-wrap items-center gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-sm font-semibold text-gray-900" x-text="opp.label"></span>
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full"
                                :class="opp.ratio >= 4 ? 'bg-green-100 text-green-800' : opp.ratio >= 3 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                                x-text="opp.ratio + '× return'"></span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Take <span class="font-medium text-blue-700" x-text="opp.alDays + (opp.alDays === 1 ? ' day' : ' days') + ' AL'"></span>
                            → get <span class="font-medium text-green-700" x-text="opp.totalDaysOff + ' days off'"></span>
                            <span class="text-gray-400" x-text="'(' + opp.fullRange + ')'"></span>
                        </p>
                        <div class="flex flex-wrap gap-1 mt-1.5">
                            <template x-for="bh in opp.nearbyBH" :key="bh">
                                <span class="text-xs px-1.5 py-0.5 rounded bg-amber-50 border border-amber-200 text-amber-700" x-text="bh"></span>
                            </template>
                        </div>
                    </div>
                    <button @click="applyOpportunity(opp)"
                        class="flex-shrink-0 text-sm px-3 py-1.5 rounded-lg border transition-colors"
                        :class="opp.gapDays.every(d => selectedAL.includes(d))
                            ? 'bg-blue-50 border-blue-300 text-blue-700'
                            : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50'"
                        x-text="opp.gapDays.every(d => selectedAL.includes(d)) ? '✓ Added' : 'Use this'">
                    </button>
                </div>
            </template>
        </div>
    </div>

    {{-- Legend --}}
    <div class="flex flex-wrap gap-3 text-xs text-gray-600">
        <span class="flex items-center gap-1.5"><span class="w-4 h-4 rounded bg-amber-100 border border-amber-300 inline-block"></span> Bank holiday</span>
        <span class="flex items-center gap-1.5"><span class="w-4 h-4 rounded bg-blue-100 border border-blue-300 inline-block"></span> Your AL</span>
        <span class="flex items-center gap-1.5"><span class="w-4 h-4 rounded bg-green-50 border border-green-400 inline-block"></span> Suggested bridge</span>
        <span class="flex items-center gap-1.5"><span class="w-4 h-4 rounded bg-gray-100 inline-block"></span> Weekend</span>
    </div>

    {{-- Month navigation --}}
    <div class="flex items-center justify-between">
        <button @click="prevMonth()"
            :disabled="currentMonth === 0 && year === 2026"
            class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg bg-white hover:bg-gray-50 transition-colors flex items-center gap-1 disabled:opacity-40 disabled:cursor-not-allowed">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Prev
        </button>
        <span class="text-sm font-semibold text-gray-700" x-text="calendarMonths[currentMonth]?.name ?? ''"></span>
        <button @click="nextMonth()"
            :disabled="currentMonth === 11 && year === 2028"
            class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg bg-white hover:bg-gray-50 transition-colors flex items-center gap-1 disabled:opacity-40 disabled:cursor-not-allowed">
            Next
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
    </div>

    {{-- Calendar — only the active month is in the DOM --}}
    <template x-if="calendarMonths[currentMonth]">
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <template x-for="(month, mIdx) in [calendarMonths[currentMonth]]" :key="month.key">
            <div>

                {{-- Month header --}}
                <div class="px-4 py-2.5 bg-gray-50 border-b border-gray-200">
                    <span class="text-sm font-semibold text-gray-800" x-text="month.name"></span>
                </div>

                {{-- Day headers — static, no x-for to avoid duplicate key issues --}}
                <div class="grid grid-cols-7 border-b border-gray-100 text-center text-xs font-medium text-gray-400">
                    <div class="py-1.5">Mon</div>
                    <div class="py-1.5">Tue</div>
                    <div class="py-1.5">Wed</div>
                    <div class="py-1.5">Thu</div>
                    <div class="py-1.5">Fri</div>
                    <div class="py-1.5 text-gray-300">Sat</div>
                    <div class="py-1.5 text-gray-300">Sun</div>
                </div>

                {{-- Weeks --}}
                <template x-for="week in month.weeks" :key="week[0].ds">
                    <div class="grid grid-cols-7">
                        <template x-for="cell in week" :key="cell.ds">
                            <div
                                @click="cell.clickable ? toggleAL(cell.ds) : null"
                                :title="cell.title"
                                class="text-center py-2 text-xs transition-colors select-none"
                                :class="cellClass(cell)"
                                x-text="cell.label"
                            ></div>
                        </template>
                    </div>
                </template>
            </div>
            </template>
        </div>
    </template>

    {{-- Info tip --}}
    <div class="rounded-xl bg-blue-50 border border-blue-200 p-4 text-sm text-blue-800">
        <span class="font-semibold">How to use: </span>
        Click any working day on the calendar to add it as annual leave, or use the "Use this" buttons to apply a suggested opportunity. The efficiency score shows how many days off you get per day of leave taken.
    </div>

</div>

@push('scripts')
<script>
function leaveOptimiser() {
    return {
        country:      'northern-ireland',
        year:         2026,
        selectedAL:   [],
        currentMonth: new Date().getMonth(), // 0-11, defaults to current month

        // Cached — rebuilt only when country/year changes
        calendarMonths:  [],
        opportunities:   [],
        _opportunitySet: new Set(),
        _freeDaySet:     new Set(),
        _holidays:       {},

        TODAY: (function() {
            const d = new Date();
            return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
        })(),

        HOLIDAYS: {
            england: {
                2026: {
                    '2026-01-01': "New Year's Day",
                    '2026-04-03': 'Good Friday',
                    '2026-04-06': 'Easter Monday',
                    '2026-05-04': 'Early May Bank Holiday',
                    '2026-05-25': 'Spring Bank Holiday',
                    '2026-08-31': 'Summer Bank Holiday',
                    '2026-12-25': 'Christmas Day',
                    '2026-12-28': 'Boxing Day (substitute)',
                },
                2027: {
                    '2027-01-01': "New Year's Day",
                    '2027-03-26': 'Good Friday',
                    '2027-03-29': 'Easter Monday',
                    '2027-05-03': 'Early May Bank Holiday',
                    '2027-05-31': 'Spring Bank Holiday',
                    '2027-08-30': 'Summer Bank Holiday',
                    '2027-12-27': 'Christmas Day (substitute)',
                    '2027-12-28': 'Boxing Day (substitute)',
                },
                2028: {
                    '2028-01-03': "New Year's Day (substitute)",
                    '2028-04-14': 'Good Friday',
                    '2028-04-17': 'Easter Monday',
                    '2028-05-01': 'Early May Bank Holiday',
                    '2028-05-29': 'Spring Bank Holiday',
                    '2028-08-28': 'Summer Bank Holiday',
                    '2028-12-25': 'Christmas Day',
                    '2028-12-26': 'Boxing Day',
                },
            },
            scotland: {
                2026: {
                    '2026-01-01': "New Year's Day",
                    '2026-01-02': '2nd January',
                    '2026-04-03': 'Good Friday',
                    '2026-05-04': 'Early May Bank Holiday',
                    '2026-05-25': 'Spring Bank Holiday',
                    '2026-08-03': 'Summer Bank Holiday',
                    '2026-11-30': "St Andrew's Day",
                    '2026-12-25': 'Christmas Day',
                    '2026-12-28': 'Boxing Day (substitute)',
                },
                2027: {
                    '2027-01-01': "New Year's Day",
                    '2027-01-04': '2nd January (substitute)',
                    '2027-03-26': 'Good Friday',
                    '2027-05-03': 'Early May Bank Holiday',
                    '2027-05-31': 'Spring Bank Holiday',
                    '2027-08-02': 'Summer Bank Holiday',
                    '2027-11-30': "St Andrew's Day",
                    '2027-12-27': 'Christmas Day (substitute)',
                    '2027-12-28': 'Boxing Day (substitute)',
                },
                2028: {
                    '2028-01-03': "New Year's Day (substitute)",
                    '2028-01-04': '2nd January (substitute)',
                    '2028-04-14': 'Good Friday',
                    '2028-05-01': 'Early May Bank Holiday',
                    '2028-05-29': 'Spring Bank Holiday',
                    '2028-08-07': 'Summer Bank Holiday',
                    '2028-11-30': "St Andrew's Day",
                    '2028-12-25': 'Christmas Day',
                    '2028-12-26': 'Boxing Day',
                },
            },
            'northern-ireland': {
                2026: {
                    '2026-01-01': "New Year's Day",
                    '2026-03-17': "St Patrick's Day",
                    '2026-04-03': 'Good Friday',
                    '2026-04-06': 'Easter Monday',
                    '2026-05-04': 'Early May Bank Holiday',
                    '2026-05-25': 'Spring Bank Holiday',
                    '2026-07-13': 'Battle of the Boyne (substitute)',
                    '2026-08-31': 'Summer Bank Holiday',
                    '2026-12-25': 'Christmas Day',
                    '2026-12-28': 'Boxing Day (substitute)',
                },
                2027: {
                    '2027-01-01': "New Year's Day",
                    '2027-03-17': "St Patrick's Day",
                    '2027-03-26': 'Good Friday',
                    '2027-03-29': 'Easter Monday',
                    '2027-05-03': 'Early May Bank Holiday',
                    '2027-05-31': 'Spring Bank Holiday',
                    '2027-07-12': 'Battle of the Boyne',
                    '2027-08-30': 'Summer Bank Holiday',
                    '2027-12-27': 'Christmas Day (substitute)',
                    '2027-12-28': 'Boxing Day (substitute)',
                },
                2028: {
                    '2028-01-03': "New Year's Day (substitute)",
                    '2028-03-17': "St Patrick's Day",
                    '2028-04-14': 'Good Friday',
                    '2028-04-17': 'Easter Monday',
                    '2028-05-01': 'Early May Bank Holiday',
                    '2028-05-29': 'Spring Bank Holiday',
                    '2028-07-12': 'Battle of the Boyne',
                    '2028-08-28': 'Summer Bank Holiday',
                    '2028-12-25': 'Christmas Day',
                    '2028-12-26': 'Boxing Day',
                },
            },
            ireland: {
                2026: {
                    '2026-01-01': "New Year's Day",
                    '2026-02-02': "St Brigid's Day",
                    '2026-03-17': "St Patrick's Day",
                    '2026-04-06': 'Easter Monday',
                    '2026-05-04': 'May Bank Holiday',
                    '2026-06-01': 'June Bank Holiday',
                    '2026-08-03': 'August Bank Holiday',
                    '2026-10-26': 'October Bank Holiday',
                    '2026-12-25': 'Christmas Day',
                    '2026-12-28': "St Stephen's Day (substitute)",
                },
                2027: {
                    '2027-01-01': "New Year's Day",
                    '2027-02-01': "St Brigid's Day",
                    '2027-03-17': "St Patrick's Day",
                    '2027-03-29': 'Easter Monday',
                    '2027-05-03': 'May Bank Holiday',
                    '2027-06-07': 'June Bank Holiday',
                    '2027-08-02': 'August Bank Holiday',
                    '2027-10-25': 'October Bank Holiday',
                    '2027-12-27': 'Christmas Day (substitute)',
                    '2027-12-28': "St Stephen's Day (substitute)",
                },
                2028: {
                    '2028-01-03': "New Year's Day (substitute)",
                    '2028-02-07': "St Brigid's Day",
                    '2028-03-17': "St Patrick's Day",
                    '2028-04-17': 'Easter Monday',
                    '2028-05-01': 'May Bank Holiday',
                    '2028-06-05': 'June Bank Holiday',
                    '2028-08-07': 'August Bank Holiday',
                    '2028-10-30': 'October Bank Holiday',
                    '2028-12-25': 'Christmas Day',
                    '2028-12-26': "St Stephen's Day",
                },
            },
        },

        // ── Date helpers ────────────────────────────────────────────────

        ds(date) {
            return `${date.getFullYear()}-${String(date.getMonth()+1).padStart(2,'0')}-${String(date.getDate()).padStart(2,'0')}`;
        },

        addDays(ds, n) {
            const d = new Date(ds + 'T00:00:00');
            d.setDate(d.getDate() + n);
            return this.ds(d);
        },

        // Returns true for Saturday (6) or Sunday (0)
        isWeekend(ds) {
            const day = new Date(ds + 'T00:00:00').getDay();
            return day === 0 || day === 6;
        },

        // ── Month navigation ────────────────────────────────────────────

        prevMonth() {
            if (this.currentMonth > 0) {
                this.currentMonth--;
            } else if (this.year > 2026) {
                this.year--;
                this.selectedAL = [];
                this.rebuild();
                this.currentMonth = 11;
            }
        },

        nextMonth() {
            if (this.currentMonth < 11) {
                this.currentMonth++;
            } else if (this.year < 2028) {
                this.year++;
                this.selectedAL = [];
                this.rebuild();
                this.currentMonth = 0;
            }
        },

        // ── Core rebuild — called once on init and on country/year change ──

        rebuild() {
            this._holidays   = this.HOLIDAYS[this.country]?.[this.year] ?? {};
            this._freeDaySet = new Set();

            const yearDays = [];
            const cur = new Date(this.year, 0, 1);
            const end = new Date(this.year + 1, 0, 1);

            while (cur < end) {
                const dateStr = this.ds(new Date(cur));
                const bh      = dateStr in this._holidays;
                const weekend = this.isWeekend(dateStr);
                if (bh || weekend) this._freeDaySet.add(dateStr);
                yearDays.push({ ds: dateStr, bh, weekend, free: bh || weekend });
                cur.setDate(cur.getDate() + 1);
            }

            this._buildOpportunities(yearDays);
            this._buildCalendar();
        },

        _buildOpportunities(days) {
            const opps = [];
            this._opportunitySet = new Set();
            let i = 0;

            while (i < days.length) {
                if (days[i].free) { i++; continue; }

                const gapStart = i;
                while (i < days.length && !days[i].free) i++;
                const gapEnd = i;
                const gapLen = gapEnd - gapStart;

                if (gapLen >= 1 && gapLen <= 4) {
                    let j = gapStart - 1;
                    while (j >= 0 && days[j].free) j--;
                    const leftSize  = gapStart - (j + 1);
                    const leftHasBH = days.slice(j + 1, gapStart).some(d => d.bh);

                    let k = gapEnd;
                    while (k < days.length && days[k].free) k++;
                    const rightSize  = k - gapEnd;
                    const rightHasBH = days.slice(gapEnd, k).some(d => d.bh);

                    if (leftHasBH || rightHasBH) {
                        const totalDaysOff = leftSize + gapLen + rightSize;
                        const ratio        = Math.round((totalDaysOff / gapLen) * 10) / 10;

                        if (ratio >= 2) {
                            const gapDays  = days.slice(gapStart, gapEnd).map(d => d.ds);
                            const nearbyBH = [];

                            [...days.slice(j + 1, gapStart), ...days.slice(gapEnd, k)]
                                .filter(d => d.bh)
                                .forEach(d => {
                                    const name = this._holidays[d.ds];
                                    if (name && !nearbyBH.includes(name)) nearbyBH.push(name);
                                });

                            gapDays.forEach(d => this._opportunitySet.add(d));

                            opps.push({
                                id:          days[gapStart].ds,
                                label:       this._fmtRange(days[gapStart].ds, days[gapEnd - 1].ds),
                                gapDays,
                                alDays:      gapLen,
                                totalDaysOff,
                                ratio,
                                nearbyBH,
                                fullRange:   this._fmtRange(days[j + 1].ds, days[k - 1].ds),
                            });
                        }
                    }
                }
            }

            this.opportunities = opps.sort((a, b) => b.ratio - a.ratio || a.id.localeCompare(b.id));
        },

        _buildCalendar() {
            const MONTHS = ['January','February','March','April','May','June',
                            'July','August','September','October','November','December'];
            const months = [];

            for (let m = 0; m < 12; m++) {
                const first = new Date(this.year, m, 1);
                const last  = new Date(this.year, m + 1, 0);

                // Mon = 0 offset: getDay returns 0=Sun,1=Mon...6=Sat
                let startDow = first.getDay();
                startDow = startDow === 0 ? 6 : startDow - 1;

                const weeks = [];
                const cur   = new Date(first);
                cur.setDate(cur.getDate() - startDow);

                while (cur <= last) {
                    const week = [];
                    for (let d = 0; d < 7; d++) {
                        const inMonth = cur.getMonth() === m;
                        const dateStr = this.ds(new Date(cur));
                        // Weekend check runs for ALL cells (fixes alignment + styling)
                        const weekend = this.isWeekend(dateStr);
                        const bh      = inMonth && (dateStr in this._holidays);
                        const opp     = inMonth && !bh && !weekend && this._opportunitySet.has(dateStr);

                        week.push({
                            ds:        dateStr,
                            label:     inMonth ? String(cur.getDate()) : '',
                            inMonth,
                            bh,
                            weekend,
                            opp,
                            today:     dateStr === this.TODAY,
                            clickable: inMonth && !bh && !weekend,
                            title:     bh
                                ? (this._holidays[dateStr] ?? '')
                                : (opp ? 'Suggested bridge day — click to add AL' : ''),
                        });
                        cur.setDate(cur.getDate() + 1);
                    }
                    weeks.push(week);
                }

                months.push({ key: `${this.year}-${m}`, name: `${MONTHS[m]} ${this.year}`, weeks });
            }

            this.calendarMonths = months;
        },

        // ── Cell class — reactive to selectedAL ─────────────────────────

        cellClass(cell) {
            // Out-of-month padding — still show weekend tint for visual rhythm
            if (!cell.inMonth) return cell.weekend ? 'bg-gray-50 cursor-default' : 'cursor-default';

            if (cell.bh)      return 'bg-amber-100 text-amber-800 font-semibold cursor-default' + (cell.today ? ' ring-2 ring-inset ring-primary-500' : '');
            if (cell.weekend) return 'bg-gray-100 text-gray-400 cursor-default';

            const al = this.selectedAL.includes(cell.ds);
            if (al)      return 'bg-blue-100 text-blue-800 font-semibold ring-1 ring-inset ring-blue-300 cursor-pointer' + (cell.today ? ' ring-2 ring-primary-500' : '');
            if (cell.opp) return 'bg-green-50 text-green-700 ring-1 ring-inset ring-green-400 cursor-pointer' + (cell.today ? ' ring-2 ring-primary-500' : '');

            return 'text-gray-700 hover:bg-gray-50 cursor-pointer' + (cell.today ? ' ring-2 ring-inset ring-primary-500 rounded' : '');
        },

        // ── Interaction ─────────────────────────────────────────────────

        toggleAL(ds) {
            const idx = this.selectedAL.indexOf(ds);
            if (idx >= 0) this.selectedAL.splice(idx, 1);
            else this.selectedAL.push(ds);
        },

        applyOpportunity(opp) {
            const allAdded = opp.gapDays.every(d => this.selectedAL.includes(d));
            if (allAdded) {
                opp.gapDays.forEach(d => {
                    const idx = this.selectedAL.indexOf(d);
                    if (idx >= 0) this.selectedAL.splice(idx, 1);
                });
            } else {
                opp.gapDays.forEach(d => {
                    if (!this.selectedAL.includes(d)) this.selectedAL.push(d);
                });
            }

            // Navigate calendar to the month of this opportunity
            const [oppYear, oppMonth] = opp.id.split('-').map(Number);
            if (oppYear !== this.year) {
                this.year = oppYear;
                this.rebuild();
            }
            this.currentMonth = oppMonth - 1;

            // Scroll calendar into view
            this.$nextTick(() => {
                document.querySelector('[x-data]')
                    ?.querySelector('.bg-white.border.border-gray-200.rounded-xl.overflow-hidden')
                    ?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        },

        // ── Stats ───────────────────────────────────────────────────────

        computeTotalDaysOff() {
            if (this.selectedAL.length === 0) return 0;
            const allFree = new Set([...this._freeDaySet, ...this.selectedAL]);
            const visited = new Set();
            let total = 0;
            for (const alDay of this.selectedAL) {
                if (visited.has(alDay)) continue;
                const queue = [alDay];
                let size = 0;
                while (queue.length) {
                    const d = queue.shift();
                    if (visited.has(d) || !allFree.has(d)) continue;
                    visited.add(d);
                    size++;
                    const prev = this.addDays(d, -1);
                    const next = this.addDays(d,  1);
                    if (allFree.has(prev) && !visited.has(prev)) queue.push(prev);
                    if (allFree.has(next) && !visited.has(next)) queue.push(next);
                }
                total += size;
            }
            return total;
        },

        computeEfficiency() {
            if (this.selectedAL.length === 0) return 0;
            return Math.round((this.computeTotalDaysOff() / this.selectedAL.length) * 10) / 10;
        },

        // ── Formatting ──────────────────────────────────────────────────

        _fmtRange(startDs, endDs) {
            const fmt = ds => new Date(ds + 'T00:00:00').toLocaleDateString('en-GB', { day: 'numeric', month: 'short' });
            return startDs === endDs ? fmt(startDs) : `${fmt(startDs)} – ${fmt(endDs)}`;
        },
    };
}
</script>
@endpush
