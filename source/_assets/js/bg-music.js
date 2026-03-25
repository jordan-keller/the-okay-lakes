// bg-music.js

document.addEventListener("alpine:init", () => {
  Alpine.data("bgMusic", () => ({
    audio: null,
    isPlaying: false,
    isLoaded: false,
    targetVolume: 0.5,
    fadeDuration: 3000,
    fadeAnimation: null,

    init() {
      // Create audio element
      this.audio = new Audio("/assets/audio/graves-of-the-glaciers.wav");
      this.audio.loop = true;
      this.audio.volume = 0;

      // Set up event listeners
      this.audio.addEventListener("canplaythrough", () => {
        this.isLoaded = true;
        console.log("Audio loaded");
      });

      this.audio.addEventListener("error", (e) => {
        console.error("Error loading audio:", e);
        this.showError("Failed to load background music");
      });

      // Check if audio is already loaded
      if (this.audio.readyState >= 3) {
        this.isLoaded = true;
      }
    },

    fadeAudio(targetVolume, onComplete) {
      if (!this.audio) return;

      // Cancel existing fade
      if (this.fadeAnimation) {
        cancelAnimationFrame(this.fadeAnimation);
      }

      const startVolume = this.audio.volume;
      const difference = targetVolume - startVolume;
      const startTime = performance.now();

      const updateVolume = (currentTime) => {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / this.fadeDuration, 1);

        // Easing function for smoother fade
        const easeProgress =
          progress < 0.5
            ? 2 * progress * progress
            : 1 - Math.pow(-2 * progress + 2, 2) / 2;

        this.audio.volume = startVolume + difference * easeProgress;

        if (progress < 1) {
          this.fadeAnimation = requestAnimationFrame(updateVolume);
        } else {
          this.fadeAnimation = null;
          if (onComplete) onComplete();
        }
      };

      this.fadeAnimation = requestAnimationFrame(updateVolume);
    },

    play() {
      if (!this.audio || !this.isLoaded) {
        this.showError("Audio not ready yet");
        return;
      }

      const playPromise = this.audio.play();

      if (playPromise !== undefined) {
        playPromise
          .then(() => {
            this.fadeAudio(this.targetVolume);
            this.isPlaying = true;
          })
          .catch((error) => {
            console.error("Playback failed:", error);
            this.showError("Click to enable background music");
            this.isPlaying = false;
          });
      }
    },

    stop() {
      if (!this.audio) return;

      this.fadeAudio(0, () => {
        this.audio.pause();
        this.isPlaying = false;
      });
    },

    toggle() {
      if (this.isPlaying) {
        this.stop();
      } else {
        this.play();
      }
    },

    showError(message) {
      // Create toast notification
      const toast = document.createElement("div");
      toast.className =
        "fixed bottom-24 right-6 z-50 bg-red-500 text-white px-4 py-2 rounded-lg shadow-lg text-sm animate-fade-in-out";
      toast.textContent = message;
      document.body.appendChild(toast);

      setTimeout(() => {
        toast.remove();
      }, 3000);
    },

    // Clean up on component destroy
    destroy() {
      if (this.fadeAnimation) {
        cancelAnimationFrame(this.fadeAnimation);
      }
      if (this.audio) {
        this.audio.pause();
        this.audio = null;
      }
    },
  }));
});
