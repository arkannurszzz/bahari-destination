import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';

export default defineNuxtPlugin((nuxtApp) => {
  if (process.client) {
    gsap.registerPlugin(ScrollTrigger, SplitText);
  }

  return {
    provide: {
      gsap,
      ScrollTrigger,
      SplitText,
    },
  };
});