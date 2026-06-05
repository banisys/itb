<template>
  <div>
    <div class="inputs mb-4">
      <!-- 🟢 ورودی حداقل قیمت -->
      <div class="d-flex border rounded mb-3">
        <div
            class="d-flex justify-content-center align-items-center font-weight-bold"
            style="width: 20px; font-size: 12px; color: darkgrey"
        >
          از
        </div>
        <div style="width: calc(100% - 60px)">
          <input
              :readonly="!disabled"
              ref="minInput"
              style="font-size: 18px"
              dir="ltr"
              class="form-control w-100 border-0 font-weight-bold num-fa"
              type="text"
              :value="typedMin"
              @input="onMinInput"
              @blur="onMinBlur"
              @click="$emit('onInputClick')"
          />
        </div>
        <div
            class="d-flex justify-content-center align-items-center font-weight-bold"
            style="width: 40px; font-size: 12px; color: darkgrey"
        >
          تومان
        </div>
      </div>

      <!-- 🟢 ورودی حداکثر قیمت -->
      <div class="d-flex border rounded">
        <div
            class="d-flex justify-content-center align-items-center font-weight-bold"
            style="width: 20px; font-size: 12px; color: darkgrey"
        >
          تا
        </div>
        <div style="width: calc(100% - 60px)">
          <input
              :readonly="!disabled"
              ref="maxInput"
              style="font-size: 18px"
              dir="ltr"
              class="form-control w-100 border-0 font-weight-bold num-fa"
              type="text"
              :value="typedMax"
              @input="onMaxInput"
              @blur="onMaxBlur"
              @click="$emit('onInputClick')"
          />
        </div>
        <div
            class="d-flex justify-content-center align-items-center font-weight-bold"
            style="width: 40px; font-size: 12px; color: darkgrey"
        >
          تومان
        </div>
      </div>
    </div>

    <!-- 🟣 اسلایدر -->
    <div style="padding: 0 10px 10px 10px">
      <my-range
          :disabled="!disabled"
          dir="ltr"
          :min-price="minAllowed"
          :max-price="maxAllowed"
          :value="priceRange"
          @input="updatePriceRangeFromRange"
          @onDown="$emit('onRangeDown')"
          :step="step"
          :labels="['گران‌ترین', 'ارزان‌ترین']"
          :ruler="false"
      />
    </div>
  </div>
</template>

<script>
export default {
  name: "PricePickerParent",
  components: {
    MyRange: () => import("./MyRange.vue"),
  },
  props: {
    minAllowed: { type: Number, default: 0 },
    maxAllowed: { type: Number, default: 10000000 },
    step: { type: Number, default: 1 },
    disabled: { type: Boolean, default: false },
    value: {
      type: Object,
      default: () => ({ min: 0, max: 10000000 }),
    },
  },
  data() {
    const initial = this.value || {
      min: this.minAllowed,
      max: this.maxAllowed,
    };
    return {
      priceRange: this.clampRange(initial),
      localMin: initial.min,
      localMax: initial.max,
      // typed* نگهدارندهٔ متن داخل input (با کاما هنگام تایپ)
      typedMin: this.formatNumber(initial.min),
      typedMax: this.formatNumber(initial.max),
      // نگهدارندهٔ آخرین raw (فقط رقم‌ها) برای کمک حفظ caret
      _lastRawMin: String(initial.min || "").replace(/[^\d]/g, ""),
      _lastRawMax: String(initial.max || "").replace(/[^\d]/g, ""),
    };
  },
  watch: {
    value: {
      deep:true,
      immediate: true,
      handler(newVal) {
        console.log(newVal)
        const initial = newVal || { min: this.minAllowed, max: this.maxAllowed };
        const clamped = this.clampRange(initial);
        this.priceRange = clamped;
        this.localMin = clamped.min;
        this.localMax = clamped.max;
        this.typedMin = this.formatNumber(this.localMin);
        this.typedMax = this.formatNumber(this.localMax);
        this._lastRawMin = String(this.localMin).replace(/[^\d]/g, "");
        this._lastRawMax = String(this.localMax).replace(/[^\d]/g, "");
      }
    }
  },
  methods: {
    clamp(v, a, b) {
      if (v === null || v === undefined || Number.isNaN(v)) return a;
      return Math.min(Math.max(v, a), b);
    },
    clampRange(range) {
      let min = this.clamp(Number(range.min), this.minAllowed, this.maxAllowed);
      let max = this.clamp(Number(range.max), this.minAllowed, this.maxAllowed);
      if (min > max) [min, max] = [max, min];
      return { min, max };
    },
    formatNumber(value) {
      if (value === null || value === undefined || value === "") return "";
      const num = Number(value);
      if (isNaN(num)) return "";
      return num.toLocaleString("en-US");
    },
    // اگر رشتهٔ ورودی خالی باشد NaN برمی‌گرداند
    unformatNumberToNaN(value) {
      if (value === null || value === undefined) return NaN;
      const s = String(value).replace(/[^\d]/g, "");
      if (s === "") return NaN;
      return Number(s);
    },
    // کمک: پیدا کردن ایندکس بعد از nامین رقم در رشتهٔ فرمت‌شده
    _findIndexAfterNthDigit(formatted, n) {
      if (n <= 0) return 0;
      let count = 0;
      for (let i = 0; i < formatted.length; i++) {
        if (/\d/.test(formatted[i])) {
          count++;
          if (count === n) return i + 1; // قرار دادن caret بعد از این رقم
        }
      }
      return formatted.length;
    },

    // عمومی: فرمت حین تایپ با حفظ caret
    _handleTypingFormatting(el, incomingRaw, lastRawRefName, typedRefName) {
      // incomingRaw: مقدار فعلی ورودی (حاوی کاما و هرچیز دیگر)
      // lastRawRefName: نام فیلدی که آخرین raw را نگه می‌دارد (مث: _lastRawMin)
      // typedRefName: نام فیلدی که متن فرمت‌شده را نگه می‌دارد (مث: typedMin)

      // ذخیره caret فعلی
      const caret = el.selectionStart || 0;
      const before = incomingRaw.slice(0, caret);
      // تعداد ارقام قبل از caret در ورودی فعلی
      const digitsBefore = (before.match(/\d/g) || []).length;

      // raw فقط ارقام (حذف هر کاراکتر غیر رقم)
      const newRaw = incomingRaw.replace(/[^\d]/g, "");

      // فرمت جدیدِ نمایشی
      const formatted = newRaw === "" ? "" : Number(newRaw).toLocaleString("en-US");

      // پیدا کردن موقعیت جدید caret براساس digitsBefore
      const newCaretPos = this._findIndexAfterNthDigit(formatted, digitsBefore);

      // تنظیم مقدارهای محلی
      this[lastRawRefName] = newRaw;
      this[typedRefName] = formatted;

      // بعد از آپدیت DOM، caret را تنظیم کن
      this.$nextTick(() => {
        try {
          el.setSelectionRange(newCaretPos, newCaretPos);
        } catch (e) {
          // ignore (مثلاً اگر input غیرفعال شود)
        }
      });
    },

    // ====== handler های مخصوص فیلدها ======
    onMinInput(event) {
      const el = event.target;
      const incoming = el.value;
      // اجازه بده کاربر فیلد را کاملاً پاک کند (incomingRaw === "")
      this._handleTypingFormatting(el, incoming, "_lastRawMin", "typedMin");
      // در حین تایپ ما localMin را تغییر نمیدهیم — مقدار نهایی هنگام blur ست می‌شود
    },

    onMaxInput(event) {
      const el = event.target;
      const incoming = el.value;
      this._handleTypingFormatting(el, incoming, "_lastRawMax", "typedMax");
    },

    // 🟡 بررسی بعد از اتمام تایپ فیلد "از"
    onMinBlur() {
      const rawNum = this.unformatNumberToNaN(this.typedMin);
      // اگر کاربر فیلد را خالی گذاشت، رفتار: بازگرداندن به مقدار قبلیِ localMin یا minAllowed
      let num;
      if (Number.isNaN(rawNum)) {
        // اگر قبلاً localMin موجود هست از آن استفاده کن، وگرنه از minAllowed
        num = (this.localMin !== null && this.localMin !== undefined) ? this.localMin : this.minAllowed;
      } else {
        num = rawNum;
      }

      // کلمپ کردن نسبت به بازه و نسبت به localMax
      // توجه: می‌خواهیم min < max، بنابراین حد بالایی min = localMax - 1 (یا localMax اگر اجازه برابری داده شده)
      const upperLimit = (this.localMax !== null && this.localMax !== undefined) ? this.localMax - 1 : this.maxAllowed;
      num = this.clamp(Number(num), this.minAllowed, upperLimit);

      // اگر به هر دلیل num >= localMax تنظیمش کن به localMax -1
      if (this.localMax !== null && num >= this.localMax) {
        num = Math.max(this.minAllowed, this.localMax - 1);
      }

      this.localMin = num;
      this.priceRange = { ...this.priceRange, min: num };
      this.typedMin = this.formatNumber(num);
      this._lastRawMin = String(num).replace(/[^\d]/g, "");
      this.$emit("input", this.priceRange);
    },

    // 🟡 بررسی بعد از اتمام تایپ فیلد "تا"
    onMaxBlur() {
      const rawNum = this.unformatNumberToNaN(this.typedMax);
      let num;
      if (Number.isNaN(rawNum)) {
        // اگر خالی، از localMax قبلی یا maxAllowed استفاده کن
        num = (this.localMax !== null && this.localMax !== undefined) ? this.localMax : this.maxAllowed;
      } else {
        num = rawNum;
      }

      // حد پایین max = localMin + 1
      const lowerLimit = (this.localMin !== null && this.localMin !== undefined) ? this.localMin + 1 : this.minAllowed;
      num = this.clamp(Number(num), lowerLimit, this.maxAllowed);

      if (this.localMin !== null && num <= this.localMin) {
        num = Math.min(this.maxAllowed, this.localMin + 1);
      }

      this.localMax = num;
      this.priceRange = { ...this.priceRange, max: num };
      this.typedMax = this.formatNumber(num);
      this._lastRawMax = String(num).replace(/[^\d]/g, "");
      this.$emit("input", this.priceRange);
    },

    updatePriceRangeFromRange(newRange) {
      const clamped = this.clampRange(newRange);
      this.priceRange = clamped;
      this.localMin = clamped.min;
      this.localMax = clamped.max;
      this.typedMin = this.formatNumber(this.localMin);
      this.typedMax = this.formatNumber(this.localMax);
      this._lastRawMin = String(this.localMin).replace(/\D/g, "");
      this._lastRawMax = String(this.localMax).replace(/\D/g, "");
      this.$emit("input", clamped);
    },
  },
};
</script>

<style scoped>
input:focus {
  outline: none;
  box-shadow: none;
}
.num-fa {
  text-align: left;
}
</style>
