<template>
    <div>
        <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>

        <!-- admin-calendar-task-done-form -->
        <admin-calendar-task-done-form
            :user="user"
            @callback="refreshActiveMonth"
            :task="selectedTask">
        </admin-calendar-task-done-form>

        <!-- admin-calendar-task-postpone-form -->
        <admin-calendar-task-postpone-form
            @callback="refreshActiveMonth"
            :task="selectedTask">
        </admin-calendar-task-postpone-form>

        <div class="card calendar" v-if="show === true">
            <div class="card-header">

                <button class="btn btn-primary float-left mr-5" @click="gotoNow" :disabled="buttonsDisabled">برو به امروز</button>


                <div class="float-left mr-5">
                    <button :disabled="buttonsDisabled" @click="previous"
                            class="previous mr-3 btn btn-light"><i class="fa fa-chevron-right"></i>
                        قبل
                    </button>
                    <button :disabled="buttonsDisabled" @click="next" class="next btn btn-light">بعد
                        <i class="fa fa-chevron-left"></i></button>
                </div>

                <span class="title float-left">
                    <template v-if="activeMonth">
                        {{ activeMonth.name }}
                    </template>
                    <template v-if="activeYear">
                         {{ activeYear.id }}
                    </template>
                </span>

                <template v-if="setVacationsStatus === false">
                    <button :class="['btn', 'btn-outline-primary', 'float-right', layout === 'day' ? 'active' : '']"
                            :disabled="buttonsDisabled"
                            @click="setLayout('day')">
                        روز
                    </button>
                    <!--
                    <button :class="['btn', 'btn-outline-success', 'float-right', layout === 'week' ? 'active' : '']"
                            :disabled="buttonsDisabled"
                            @click="setLayout('week')">
                        هفته
                    </button>
                    -->
                    <button :class="['btn', 'btn-outline-info', 'float-right', layout === 'month' ? 'active' : '']"
                            :disabled="buttonsDisabled"
                            @click="setLayout('month')">
                        ماه
                    </button>
                </template>

                <div v-if="$root.can('update', 'Calendar', user) && layout === 'month'" class="float-right">
                    <button v-if="setVacationsStatus === false" class="btn btn-danger" :disabled="buttonsDisabled"
                            @click="editVacations">تعیین روزهای تعطیل
                    </button>
                    <template v-else>
                        <button class="btn btn-info" @click="updateVacations">
                            <i class="fa fa-save"></i>
                            ذخیره
                        </button>
                        <button class="btn btn-secondary" @click="cancelVacations">
                            <i class="fa fa-close"></i>
                            انصراف
                        </button>
                    </template>
                </div>
            </div>
            <div class="card-body">
                <div v-if="layout === 'month' && activeMonth" class="layout-month">
                    <div v-for="dayHeaderName in daysOfWeek" class="day-name">{{ dayHeaderName }}</div>

                    <div v-for="i in daysOfWeek.indexOf(activeMonth.weeks[0].days[0].name)" class="day disabled"></div>

                    <div v-for="week in activeMonth.weeks">
                        <div v-for="(day, index) in week.days"
                             :class="['day', (day['vacation'] ? 'table-danger' : ''), day['tasks'].length ? 'has-tasks' : '']" @click="onDayClick(day, index)">
                            <span
                                :class="['head', (isToday(activeYear.id, activeMonth.id, day.id) === true ? 'badge badge-pill badge-primary' : ''), (day['vacation'] ? 'text-danger font-weight-bold' : '')]">
                                {{ day.id }}
                            </span>
                            <div class="body">
                                <div v-for="(task, i) in day['tasks']">
                                    <template v-if="i < 4">
                                        <div :class="['text-truncate', 'task', taskStatuses[task.status]['class']]" :title="taskStatuses[task.status]['title']">
                                            {{ task.store_relation.store.seller.store_name }}
                                        </div>
                                    </template>
                                    <template v-else-if="i === 4">
                                        <div class="text-truncate task more">
                                            {{ day['tasks'].length - 4 }}
                                            مورد دیگر
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-if="layout === 'week'" class="layout-week">
                    week
                </div>
                <div v-if="layout === 'day' && activeDay" class="layout-day">
                    <div class="text-center">
                        <h2>{{ activeDay.name }}</h2>
                        <h2><span :class="['badge', 'badge-pill', (isToday(activeDay.year_id, activeDay.month_id, activeDay.id) === true ? 'badge-primary' : 'badge-light')]"
                                  style="font-size:22px;">
                            {{ parseInt(activeDay.id) }}
                        </span></h2>
                    </div>
                    <div v-for="h in 24" class="hour">
                        <template v-for="task in activeDay.tasks">
                            <template v-if="parseInt(task.dodate.substr(11, 2)) === h - 1">
                                <div :class="['task', taskStatuses[task.status]['class1']]" :title="taskStatuses[task.status]['title']">
                                    <div class="row">
                                        <div class="col-2">
                                            <div class="text-secondary">
                                                <i class="fa fa-clock-o"></i>
                                                <span dir="ltr" class="en">
                                                    {{ task.dodate.substr(11, 5) }}
                                                </span>
                                            </div>
                                            <div class="font-weight-bold text-center">
                                                <a href="#" class="text-dark" @click.prevent="$root.viewStoreInCrm(task.store_relation.store.seller.id)">{{ task.store_relation.store.seller.store_name }}</a>
                                            </div>
                                        </div>
                                        <div class="col-8" style="border-left: 1px solid #ffffff;border-right: 1px solid #ffffff">
                                            <span class="text-secondary">
                                                {{ task.store_relation.admin.name }}
                                            </span>:

                                            <div>{{ task.store_relation.text }}</div>

                                            <template v-if="task.comment">
                                                <div class="text-secondary">
                                                    <hr />
                                                    {{ task.comment }}
                                                </div>
                                            </template>

                                        </div>

                                        <div class="col-2" v-if="canEditTask(task)">
                                            <button class="btn btn-sm btn-success btn-block" @click="done(task)">
                                                <i class="fa fa-check"></i>
                                                انجام شد
                                            </button>
                                            <button class="btn btn-sm btn-secondary btn-block" @click="postPone(task)">
                                                <i class="fa fa-clock-o"></i>
                                                دوباره یادآوری کن
                                            </button>
                                        </div>

                                    </div>


                                </div>
                            </template>
                        </template>
                        <span class="label nowrap">{{ h < 24 ? h + ':00' : '' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import AdminCalendarTaskDoneForm from "./TaskDoneForm";
    import AdminCalendarTaskPostponeForm from "./TaskPostponeForm";
    export default {
        name: 'admin-calendar',
        components: {AdminCalendarTaskDoneForm, AdminCalendarTaskPostponeForm},
        data() {
            let self = this;

            /**
             *
             * day: {
             *     "id": "01",
             *     "year_id": "1398",
             *     "month_id": "01",
             *     "week_id": "1",
             *     "name": "saturday",
             *     "vacation": 0,
             *     "tasks": [task1, task2, ...]
             * }
             *
             * week: {
             *      "id": "1",
             *      "days": [day1, day2, ...]
             * },
             *
             * month: {
             *     "id": "01",
             *     "name": "farvardin",
             *     "weeks": [week1, week2, ...]
             * }
             *
             * year: {
             *     "id": "1398",
             *     months: [month1, month2, ...]
             * }
             *
             * years: [year1, year2, ...]
             *
             */
            return {
                taskStatuses: {
                    'c': {title: 'اقدام نشده', class: 'bg-magenta', class1: 'table-magenta'},
                    'p': {title: 'تاریخ گذشته', class: 'bg-danger', class1: 'table-danger'},
                    'd': {title: 'انجام شده', class: 'bg-success line-through', class1: 'table-success'},
                },
                loadingAjax: false,
                show: false,
                monthsOfYear: ['فروردین', 'اردیبشهت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'],
                daysOfWeek: ['شنبه', 'یکشنبه', 'دوشنبه', 'سه شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'],
                hoursOfDay: ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23'],
                years: [],
                now: '',
                title: '',
                layout: 'month',
                activeYear: null,
                activeMonth: null,
                activeWeek: null,
                activeDay: null,
                setVacationsStatus: false,
                buttonsDisabled: true,
                selectedTask: null,
            };
        },
        props: {
            'user': {
                type: Object,
                required: true
            },
        },
        computed: {
            apiUrl: function () {
                let self = this;

                return self.$root.siteUrl + 'admin/calendar';
            },
        },
        watch: {
            activeMonth() {
                console.log('activeMonth');
            }
        },
        methods: {
            canEditTask(task) {
                let self = this;

                return task.status === 'c' && self.$root.can('update', 'Task', self.user) && task.store_relation.admin_id === self.user.id;
            },
            goto(strDate) {
                let self = this;

                self.buttonsDisabled = true;
                self.setActive(strDate, true);
                self.buttonsDisabled = false;
            },
            gotoNow() {
                let self = this;

                self.buttonsDisabled = true;
                //console.log();
                self.setActive(self.now.y + '-' + self.now.m + '-' + self.now.d + ' ' + self.now.h, true);
                self.buttonsDisabled = false;
            },
            isToday(y, m, d) {
                let self = this;

                if (!y || !m || !d) {
                    return false;
                }

                if (self.now && parseInt(self.now['y']) === parseInt(y) && parseInt(self.now['m']) === parseInt(m) && parseInt(self.now['d']) === parseInt(d)) {
                    return true;
                } else {
                    return false;
                }
            },
            onDayClick(data, index) {
                let self = this;

                if (self.setVacationsStatus === true) {
                    if (!data.hasOwnProperty('orig-vacation')) {
                        data['orig-vacation'] = data['vacation'];
                    }

                    data['vacation'] = parseInt(data['vacation']) === 0 ? 1 : 0;

                    self.redraw();
                } else {
                    if (data['tasks'].length) {
                        self.goto(data.year_id + '-' + data.month_id + '-' + data.id + ' 1');
                        self.setLayout('day');
                    }
                }
            },
            editVacations() {
                let self = this;

                self.setVacationsStatus = true;
                self.$root.toastr.info('روزهای تعطیل را انتخاب و بعد از اتمام، روی ذخیره کلیک کنید!');
            },
            cancelVacations() {
                let self = this;

                self.setVacationsStatus = false;

                self.years.forEach(function (y) {
                    y.months.forEach(function (m) {
                        m.weeks.forEach(function (w) {
                            w.days.forEach(function (d, index) {
                                if (d.hasOwnProperty('orig-vacation')) {
                                    d['vacation'] = d['orig-vacation'];
                                    w.days[index] = self.$root.copy(d, 'orig-vacation');
                                }
                            });
                        });
                    });
                });

                self.redraw();
            },
            updateVacations() {
                let self = this;

                let vacations = [];
                self.years.forEach(function (y) {
                    y.months.forEach(function (m) {
                        m.weeks.forEach(function (w) {
                            w.days.forEach(function (d, index) {
                                if (d['vacation']) {
                                    vacations.push(y.id + '-' + m.id + '-' + d.id);
                                }
                            });
                        });
                    });
                });

                self.loadingAjax = true;
                axios['post'](self.apiUrl, {vacations: vacations})
                    .then(function (response) {
                        self.fullRefresh();

                        self.setVacationsStatus = false;
                        self.loadingAjax = false;
                    })
                    .catch(function (error) {
                        if (error.response) {

                        }

                        self.loadingAjax = false;
                    });
            },
            isMonthLoaded(year_id, month_id) {
                let self = this;

                let y = self.years.find(function (el) {
                    return parseInt(el.id) === parseInt(year_id);
                });

                if (y) {
                    let m = y.months.find(function (el) {
                        return parseInt(el.id) === parseInt(month_id);
                    });

                    if (m) {
                        return m;
                    }
                }

                return false;
            },
            addMonth(month) {
                let self = this;
                let added = false;
                let found = null;

                let y = self.years.find(function (el) {
                    return parseInt(el.id) === parseInt(month.year_id);
                });

                if (!y) {
                    self.years.push({
                        'id': month.year_id,
                        'months': [month],
                    });
                } else {
                    found = y.months.find(function (el) {
                        return parseInt(el.id) === parseInt(month.id);
                    });

                    if (found) {
                        found.id = month.id;
                        found.year_id = month.year_id;
                        found.name = month.name;
                        found.weeks = month.weeks;
                    } else {
                        let months = [];
                        y.months.forEach(function (el) {
                            if (!added && parseInt(el.id) > parseInt(month.id)) {
                                months.push(month);
                                added = true;
                            }

                            months.push(el);
                        });

                        if (added === false) {
                            months.push(month);
                        }

                        y.months = months;
                    }
                }
            },
            refresh(year_id, month_id, callback, force) {
                let self = this;

                let m = self.isMonthLoaded(year_id, month_id);

                if (!force) {
                    if (m) {
                        if (callback) {
                            callback({
                                'month': m,
                                'now': self.now
                            });
                        }
                        return;
                    }
                }


                //console.log(year_id);

                self.loadingAjax = true;
                axios['get'](self.apiUrl, {params: {month: (year_id && month_id) ? (year_id + '-' + month_id) : ''}})
                    .then(function (response) {
                        self.addMonth(response.data.month);
                        self.now = response.data.now;

                        //console.log(response.data);

                        if (callback) {
                            callback(response.data);
                        }

                        self.loadingAjax = false;
                    })
                    .catch(function (error) {
                        if (error.response) {

                        }

                        self.loadingAjax = false;
                    });
            },
            redraw() {
                let self = this;

                self.show = false;
                self.show = true;
            },
            setLayout(layout) {
                let self = this;

                self.layout = layout;
                self.saveState();
            },
            previous() {
                let self = this;
                self.buttonsDisabled = true;

                let y, m, d;
                switch (self.layout) {
                    case 'month':
                        m = parseInt(self.activeMonth.id) - 1;
                        y = parseInt(self.activeYear.id);
                        if (m < 1) {
                            m = 12;
                            y = y - 1;
                        }

                        self.refresh(y, m, function (data) {
                            self.setActive(y + '-' + m + '-1 0', true);
                            self.buttonsDisabled = false;
                        });

                        break;
                    case 'day':
                        let day = self.activeWeek.days[self.activeWeek.days.indexOf(self.activeDay) - 1];
                        if (day) {
                            self.goto(day.year_id + '-' + day.month_id + '-' + day.id + ' 0');
                            return;
                        }

                        let week = self.activeMonth.weeks[self.activeMonth.weeks.indexOf(self.activeWeek) - 1];
                        if (week) {
                            day = week.days[week.days.length - 1];
                            self.goto(day.year_id + '-' + day.month_id + '-' + day.id + ' 0');
                            return;
                        }

                        let month = self.activeYear.months[self.activeYear.months.indexOf(self.activeMonth) - 1];
                        if (month) {
                            day = month.weeks[month.weeks.length - 1].days[month.weeks[month.weeks.length - 1].days.length - 1];
                            self.goto(day.year_id + '-' + day.month_id + '-' + day.id + ' 0');
                            return;
                        }

                        y = parseInt(self.activeDay.year_id);
                        self.goto((y - 1) + '-01-01 0');

                        break;
                }
            },
            next() {
                let self = this;
                self.buttonsDisabled = true;

                let y, m, d;
                switch (self.layout) {
                    case 'month':
                        m = parseInt(self.activeMonth.id) + 1;
                        y = parseInt(self.activeYear.id);
                        if (m > 12) {
                            m = 1;
                            y = y + 1;
                        }

                        self.refresh(y, m, function (data) {
                            self.setActive(y + '-' + m + '-1 0', true);
                            self.buttonsDisabled = false;
                        });

                        break;
                    case 'day':
                        let day = self.activeWeek.days[self.activeWeek.days.indexOf(self.activeDay) + 1];
                        if (day) {
                            self.goto(day.year_id + '-' + day.month_id + '-' + day.id + ' 0');
                            return;
                        }

                        let week = self.activeMonth.weeks[self.activeMonth.weeks.indexOf(self.activeWeek) + 1];
                        if (week) {
                            day = week.days[0];
                            self.goto(day.year_id + '-' + day.month_id + '-' + day.id + ' 0');
                            return;
                        }

                        let month = self.activeYear.months[self.activeYear.months.indexOf(self.activeMonth) + 1];
                        if (month) {
                            day = month.weeks[0].days[0];
                            self.goto(day.year_id + '-' + day.month_id + '-' + day.id + ' 0');
                            return;
                        }

                        y = parseInt(self.activeDay.year_id);
                        self.goto((y + 1) + '-01-01 0');

                        break;
                }
            },
            saveState() {
                let self = this;
                let key = self.apiUrl;

                let state = {
                    layout: self.layout,
                };

                localStorage.setItem(key, JSON.stringify(state));
            },
            readState() {
                let self = this;
                let key = self.apiUrl;

                let state = localStorage.getItem(key);
                if (state) {
                    state = JSON.parse(state);

                    self.layout = state.layout;
                    if (state.date) {
                        self.goto(state.date.replaceArray(['/'], ['-']));
                        //console.log('1399/05/04');
                        return;
                    }
                }

                self.gotoNow();
            },
            setActive(strDate, preload) {
                //console.log('setActive');
                let self = this;
                let temp = strDate.split(' ');
                let temp1 = temp[0].split('-');
                let year_id = temp1[0];
                let month_id = temp1[1];
                let day_id = temp1[2];
                let hour_id = temp[1];

                let y, m, w, d;
                y = self.years.find(function (el) {
                    return parseInt(el.id) === parseInt(year_id);
                });

                if (y) {
                    self.activeYear = y;

                    m = y.months.find(function (el) {
                        return parseInt(el.id) === parseInt(month_id);
                    });

                    if (m) {
                        self.activeMonth = m;

                        m.weeks.forEach(function (w) {
                            w.days.forEach(function (d) {
                                if (parseInt(d.id) === parseInt(day_id)) {
                                    self.activeDay = d;
                                    self.activeWeek = w;
                                }
                            })
                        });
                    } else {
                        self.refresh(year_id, month_id, function (data) {
                            self.setActive(strDate, true);
                        });

                        return;
                    }
                } else {
                    self.refresh(year_id, month_id, function (data) {
                        self.setActive(strDate, true);
                    });

                    return;
                }



                // preLoad 2 months before and after active day
                if (preload === true) {
                    month_id = parseInt(month_id);
                    year_id = parseInt(year_id);
                    let offset = [1, 1, 1, -4, -1, -1];
                    offset.forEach(function (el) {
                        month_id = month_id + el;
                        if (month_id > 12) {
                            month_id = 1;
                            year_id = year_id + 1;
                        }
                        if (month_id < 1) {
                            month_id = 12;
                            year_id = year_id - 1;
                        }

                        self.refresh(year_id, month_id);
                    });
                }


                self.redraw();
            },
            fullRefresh() {
                let self = this;

                let y, m;
                y = self.activeYear.id;
                m = self.activeMonth.id;

                self.activeYear = null;
                self.activeMonth = null;
                self.activeWeek = null;
                self.activeDay = null;

                self.years = [];

                self.refresh(y, m);
                self.setActive(y + '-' + m + '-' + '01 0', true);
            },
            done(task) {
                this.selectedTask = task;
                this.$root.showModal('admin-calendar-task-done-form-modal');
            },
            postPone(task) {
                this.selectedTask = task;
                this.$root.showModal('admin-calendar-task-postpone-form-modal');
            },
            refreshActiveMonth() {
                let self = this;

                let year_id = self.activeYear.id;
                let month_id = self.activeMonth.id;
                let day_id = self.activeDay.id;
                self.refresh(year_id, month_id, function (data) {
                    self.goto(year_id + '-' + month_id + '-' + day_id + ' 0');
                }, true);
            },

        },
        mounted() {
            let self = this;



            self.refresh('', '', function (data) {
                //self.setActive(data.now.y + '-' + data.now.m + '-' + data.now.d + ' ' + data.now.h, true);
                //self.gotoNow();
                self.readState();
                self.buttonsDisabled = false;
            });

            //console.log('ok');
            window.Calendar = this;
        }
    }
</script>

