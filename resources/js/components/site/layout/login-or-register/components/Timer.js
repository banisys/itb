export const timer = {
    data() {
        return {
            timerPassedTime: null,
            timerFinished: false,
            timerInterval: null
        }
    },
    methods: {
        startTimer(seconds) {
            this.timerInterval = setInterval(() => {
                seconds -= 1;
                if (seconds <= 0) {
                    clearInterval(this.timerInterval);
                    this.timerFinished = true;
                }
                this.calculatePassedTime(seconds);
            }, 1000);
        },
        clearTimer() {
            if(this.timerInterval){
                clearInterval(this.timerInterval);
            }
        },
        calculatePassedTime(sec_num) {
            let hours = Math.floor(sec_num / 3600);
            let minutes = Math.floor((sec_num - (hours * 3600)) / 60);
            let seconds = sec_num - (hours * 3600) - (minutes * 60);
            if (hours < 10) {
                hours = "0" + hours;
            }
            if (minutes < 10) {
                minutes = "0" + minutes;
            }
            if (seconds < 10) {
                seconds = "0" + seconds;
            }
            this.timerPassedTime = minutes + ':' + seconds;
        }

    },
}