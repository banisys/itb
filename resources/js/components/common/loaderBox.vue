<template>
  <div class="loader-box rounded overflow-hidden">
    <div class="cover"></div>
<!--    <div class="magnifier">-->
<!--      <div class="itb-logo">-->
<!--        <div class="itb-loading-wrapper is-loading">-->
<!--          <div class="circle"></div>-->
<!--          <div class="circle"></div>-->
<!--        </div>-->
<!--      </div>-->
<!--      <img :src="$store.state.siteUrl + 'dist/images/itbazar-loader/logo-loader.png'" alt="loader">-->
<!--    </div>-->
  </div>
</template>

<script>
export default {
  name: "loaderBox",
}
</script>

<style lang="scss" scoped>
.itb-logo {
  top: 10px;
  width: max-content;
  position: absolute;
  left: 162px;

  .itb-loading-wrapper {
    position: absolute;
    top: 0;

    &.is-loading {
      .circle {
        &:nth-of-type(1) {
          -webkit-animation: ita-circle 0.8s ease-in infinite;
          -moz-animation: ita-circle 0.8s ease-in infinite;
        }

        &:nth-of-type(2) {
          -webkit-animation: ita-circle-2 1s ease-in infinite;
          -moz-animation: ita-circle-2 1s ease-in infinite;
        }
      }
    }

    > .circle {
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background-color: #ce1d24;
      transform-origin: 50%;
      position: absolute;
      top: 10px;
      left: -30px;

      &:nth-of-type(2) {
        top: 10px;
        left: -10px;
      }
    }
  }
}

@keyframes ita-circle {
  0% {
    transform: translateY(2px) scaleY(1) scaleX(1.25);
  }
  25%, 75% {
    transform: translateY(-5px) scaleY(1.2) scaleX(1);
  }
  50% {
    transform: translateY(-10px) scaleY(1) scaleX(1);
  }
  100% {
    transform: translateY(2px) scaleY(0.8) scaleX(0.8);
  }
}

@keyframes ita-circle-2 {
  0% {
    transform: translateY(8px) scaleY(1) scaleX(1.25);
  }
  25%, 75% {
    transform: translateY(-5px) scaleY(1.2) scaleX(1);
  }
  50% {
    transform: translateY(-10px) scaleY(1) scaleX(1);
  }
  100% {
    transform: translateY(8px) scaleY(0.8) scaleX(0.8);
  }
}

/* Add Animation */
@-webkit-keyframes animateTop {
  from {
    top: -300px;
    opacity: 0
  }
  to {
    top: 0;
    opacity: 1
  }
}

@keyframes animateTop {
  from {
    top: -300px;
    opacity: 0
  }
  to {
    top: 0;
    opacity: 1
  }
}

.magnifier {
  position: absolute;
  left: 0;
  right: 0;
  top: 0;
  bottom: 0;
  margin: auto;
  width: max-content;
  height: max-content;
}

.loader-box {
  left: 0;
  top: 0;
  bottom: 0;
  right: 0;
  position: absolute;
  width: 100%;
  z-index: 100;

  .cover {
    left: 0;
    top: 0;
    bottom: 0;
    right: 0;
    position: absolute;
    width: 100%;
    background-color: black;
    opacity: 0.1;
  }
}
</style>
