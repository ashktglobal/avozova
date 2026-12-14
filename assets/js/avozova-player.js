/**
 * File: assets/js/avozova-player.js
 */
/**
 * Avozova Theme - Sequential Ticker: Title First, Reset, Then Excerpt & Audio
 *
 * Click (or Enter / Space) on the excerpt of a post card:
 *   1. The title scrolls (only if it is wider than its box).
 *   2. The excerpt scrolls and is read aloud.
 *   3. When both the ticker and the audio are finished, the card resets.
 *
 * Every run has a token (runId). Anything that was started by an older run
 * (timers, animationend, speech callbacks) checks the token and stops itself,
 * so a stopped run can never start the excerpt or the audio a second time.
 */
document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('.avozova-post-card');

    const synth = window.speechSynthesis;
    let activeUtterance = null; // Keeps a reference so the browser does not garbage-collect it mid-speech.
    let runId = 0;              // Bumped on every stop / new start.

    /* ---------------------------------------------------------
     * Helpers
     * --------------------------------------------------------- */

    function resetCard(c) {
        c.classList.remove('is-title-playing', 'is-excerpt-playing', 'is-playing');

        const titleA = c.querySelector('.avozova-post-title a');
        if (titleA) {
            titleA.style.animation = '';
            titleA.style.transform = '';
        }

        const p = c.querySelector('.avozova-post-excerpt p');
        if (p) {
            p.style.animationDuration = '';
            p.style.animationPlayState = 'running';
        }
    }

    function stopAllAudioAndTickers() {
        runId++; // Invalidate every pending timer / callback first.
        if (synth) synth.cancel();
        cards.forEach(resetCard);
    }

    /**
     * Split text into short chunks (sentences, then by words if a sentence is
     * still too long). Long single utterances are cut off by some browsers
     * (Chrome stops after roughly 15 seconds).
     */
    function splitText(text, maxLen) {
        const clean = String(text || '').replace(/\s+/g, ' ').trim();
        const sentences = clean.match(/[^\u0964.!?]+[\u0964.!?]*/g) || [];
        const chunks = [];

        sentences.forEach(function (sentence) {
            let rest = sentence.trim();

            while (rest.length > maxLen) {
                let cut = rest.lastIndexOf(' ', maxLen);
                if (cut <= 0) cut = maxLen;
                chunks.push(rest.slice(0, cut).trim());
                rest = rest.slice(cut).trim();
            }

            if (rest) chunks.push(rest);
        });

        return chunks;
    }

    /**
     * Speak a silent utterance inside the user's tap, so browsers that only
     * allow speech after a user gesture (iOS Safari) accept the real audio
     * that starts a few seconds later.
     */
    function unlockSpeech() {
        if (!synth) return;
        const silent = new SpeechSynthesisUtterance(' ');
        silent.volume = 0;
        synth.speak(silent);
    }

    // Click outside any card resets everything.
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.avozova-post-card')) {
            stopAllAudioAndTickers();
        }
    });

    /* ---------------------------------------------------------
     * Per card
     * --------------------------------------------------------- */

    cards.forEach(card => {
        const soundBtn = card.querySelector('.avozova-sound-btn');
        const soundIcon = soundBtn ? soundBtn.querySelector('.sound-icon') : null;

        const titleEl = card.querySelector('.avozova-post-title');
        const titleA = titleEl ? titleEl.querySelector('a') : null;

        const excerptContainer = card.querySelector('.avozova-post-excerpt');
        const excerptP = excerptContainer ? excerptContainer.querySelector('p') : null;

        let isMuted = false;
        let audioRun = 0;        // Bumped when this card's audio is restarted or muted.
        let audioDone = true;
        let tickerDone = true;
        let sessionRun = 0;      // The runId of the run that owns this card right now.

        if (!excerptP || !titleA || !excerptContainer) return;

        /* ----- Accessibility: keyboard + labels ----- */

        if (!excerptContainer.hasAttribute('role')) {
            excerptContainer.setAttribute('role', 'button');
        }
        if (!excerptContainer.hasAttribute('tabindex')) {
            excerptContainer.setAttribute('tabindex', '0');
        }

        const labelMute = soundBtn ? (soundBtn.getAttribute('data-label-mute') || 'Mute audio') : '';
        const labelUnmute = soundBtn ? (soundBtn.getAttribute('data-label-unmute') || 'Unmute audio') : '';

        if (soundBtn) {
            soundBtn.setAttribute('aria-label', labelMute);
        }

        /* ----- Finish: reset only when BOTH ticker and audio are done ----- */

        function finishIfDone() {
            if (sessionRun !== runId || !audioDone || !tickerDone) return;
            resetCard(card);
        }

        /* ----- Audio ----- */

        function playAudio(text) {
            if (isMuted || !synth) return;

            const myRun = runId;
            const myAudio = ++audioRun;

            if (synth.speaking || synth.pending) synth.cancel();

            const chunks = splitText(text, 180);
            if (!chunks.length) return;

            audioDone = false;
            let index = 0;

            function isStale() {
                return myRun !== runId || myAudio !== audioRun;
            }

            function speakNext() {
                if (isStale()) return;

                if (index >= chunks.length) {
                    audioDone = true;
                    finishIfDone();
                    return;
                }

                const utterance = new SpeechSynthesisUtterance(chunks[index++]);
                utterance.lang = 'hi-IN';
                utterance.rate = 0.95;
                utterance.onend = speakNext;
                utterance.onerror = function () {
                    if (isStale()) return;
                    audioDone = true;
                    finishIfDone();
                };

                activeUtterance = utterance;
                synth.speak(utterance);
            }

            speakNext();
        }

        /* ----- Step 2: excerpt ticker + audio ----- */

        function startExcerptAndAudio(myRun) {
            if (myRun !== runId) return;

            sessionRun = myRun;
            card.classList.add('is-excerpt-playing', 'is-playing');

            const textWidth = excerptP.scrollWidth;
            const pixelsPerSecond = 28;
            let calculatedDuration = textWidth / pixelsPerSecond;
            if (calculatedDuration < 12) calculatedDuration = 12;

            excerptP.style.animationDuration = calculatedDuration + 's';
            excerptP.style.animationPlayState = 'running';

            tickerDone = false;
            audioDone = true;

            setTimeout(function () {
                if (myRun !== runId) return;
                tickerDone = true;
                finishIfDone();
            }, (calculatedDuration * 1000) + 200);

            if (!isMuted) {
                playAudio(excerptP.textContent);
            }
        }

        /* ----- Step 1: title ticker ----- */

        function startTitlePhase(myRun) {
            card.classList.add('is-title-playing');

            const titleWidth = titleA.scrollWidth;
            const containerWidth = titleEl.clientWidth;

            // Short title: go straight to the excerpt (audio starts inside this same tap).
            if (titleWidth <= containerWidth) {
                card.classList.remove('is-title-playing');
                startExcerptAndAudio(myRun);
                return;
            }

            // Long title: the audio starts later, so unlock speech now, inside the tap.
            if (!isMuted) unlockSpeech();

            const overflowDist = titleWidth - containerWidth + 15;
            const titleDuration = Math.max(overflowDist / 25, 2.5);

            titleA.style.setProperty('--scroll-dist', `-${overflowDist}px`);
            titleA.style.animation = `avozovaTitleScroll ${titleDuration}s linear forwards`;

            let finished = false;
            let fallback = null;

            function finishTitle(e) {
                if (e && e.animationName && e.animationName !== 'avozovaTitleScroll') return;
                if (finished) return;
                finished = true;

                titleA.removeEventListener('animationend', finishTitle);
                clearTimeout(fallback);

                // A stopped run only cleans up after itself.
                if (myRun !== runId) return;

                titleA.style.animation = '';
                card.classList.remove('is-title-playing');
                startExcerptAndAudio(myRun);
            }

            titleA.addEventListener('animationend', finishTitle);

            // Safety net: if the animation does not exist in the CSS, animationend never fires.
            fallback = setTimeout(finishTitle, (titleDuration * 1000) + 500);
        }

        /* ----- Start / stop ----- */

        function toggleCard() {
            const isAlreadyActive = card.classList.contains('is-title-playing') || card.classList.contains('is-excerpt-playing');
            stopAllAudioAndTickers();

            if (isAlreadyActive) return;

            startTitlePhase(runId);
        }

        excerptContainer.addEventListener('click', function (e) {
            // The sound button may sit inside the excerpt: it must not start the ticker.
            if (e.target.closest('.avozova-sound-btn')) return;

            e.preventDefault();
            toggleCard();
        });

        excerptContainer.addEventListener('keydown', function (e) {
            if (e.target !== excerptContainer) return;

            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleCard();
            }
        });

        /* ----- Mute / unmute ----- */

        if (soundBtn && soundIcon) {
            soundBtn.addEventListener('click', function (e) {
                e.preventDefault();
                isMuted = !isMuted;

                if (isMuted) {
                    soundIcon.className = 'fas fa-volume-mute sound-icon';
                    soundBtn.setAttribute('aria-label', labelUnmute);

                    audioRun++;
                    if (synth) synth.cancel();
                    audioDone = true;
                    finishIfDone();
                } else {
                    soundIcon.className = 'fas fa-volume-up sound-icon';
                    soundBtn.setAttribute('aria-label', labelMute);

                    if (card.classList.contains('is-excerpt-playing') && synth) {
                        playAudio(excerptP.textContent);
                    }
                }
            });
        }
    });
});