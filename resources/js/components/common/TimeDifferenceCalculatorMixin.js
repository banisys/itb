export default {
    data() {
        return {
            deltas: [],
        }
    },
    methods: {
        calculateDaysHoursMinutesSeconds(delta) {
            let days = Math.floor(delta / 60 / 60 / 24);
            let remainder = (delta - (days * 60 * 60 * 24));
            return ([days, ...this.calculateHoursMinutesSeconds(remainder)]);
        },

        calculateHoursMinutesSeconds(delta) {
            let hours = Math.floor(delta / 60 / 60);
            let remainder = (delta - (hours * 60 * 60));
            return ([hours, ...this.calculateMinutesSeconds(remainder)]);
        },

        calculateMinutesSeconds(delta) {
            let minutes = Math.floor(delta / 60);
            let remainder = (delta - (minutes * 60));
            return ([minutes, ...this.calculateSeconds(remainder)]);
        },

        calculateSeconds(delta) {
            return ([delta]);
        },

        calculateMonthsWeeksDaysHoursMinutesSeconds(delta) {
            let months = Math.floor(delta / 60 / 60 / 24 / 30);
            let remainder = (delta - (months * 60 * 60 * 24 * 30));
            return ([months, ...this.calculateWeeksDaysHoursMinutesSeconds(remainder)]);
        },

        calculateWeeksDaysHoursMinutesSeconds(delta) {
            let weeks = Math.floor(delta / 60 / 60 / 24 / 7);
            let remainder = (delta - (weeks * 60 * 60 * 24 * 7));
            return ([weeks, ...this.calculateDaysHoursMinutesSeconds(remainder)]);
        },

        parseDates(fromValue, toValue, maxUnits = 2, excludeUnits = []) {
            let fromMs = Date.parse(fromValue);
            let toMs = Date.parse(toValue);
            // Ensure that we have a valid date-range to work with.
            if (isNaN(fromMs) || isNaN(toMs) || (fromMs > toMs)) {
                console.group("Invalid date range - no calculations to perform.");
                console.log("From:", fromMs);
                console.log("To:", toMs);
                console.groupEnd();
                return;
            }
            let deltaSeconds = ((toMs - fromMs) / 1000);
            return this.format(this.calculateMonthsWeeksDaysHoursMinutesSeconds(deltaSeconds), maxUnits, excludeUnits);
        },

        format(values, maxUnits, excludeUnits) {
            let units = ["ماه", "هفته", "روز", "ساعت", "دقیقه", "ثانیه"];
            let result = [];
            let count = 0;

            for (let i = 0; i < values.length; i++) {
                let value = values[i];
                let unit = units[i];
                if (value > 0 && !excludeUnits.includes(unit)) {
                    result.push(value + ' ' + unit);
                    count++;
                }
                if (count >= maxUnits) {
                    break;
                }
            }

            return result.join(' و ') + ' پیش';
        }
    }
}