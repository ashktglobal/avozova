/**
 * Avozova Theme - Sequential Ticker: Title First, Reset, Then Excerpt & Audio
 */
document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('.avozova-post-card');
    
    const synth = window.speechSynthesis;
    let activeUtterance = null;

    function stopAllAudioAndTickers() {
        if (synth) synth.cancel();
        cards.forEach(c => {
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
        });
    }

    // कार्ड के बाहर कहीं भी क्लिक करने पर सब कुछ रीसेट हो जाएगा
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.avozova-post-card')) {
            stopAllAudioAndTickers();
        }
    });

    cards.forEach(card => {
        const soundBtn = card.querySelector('.avozova-sound-btn');
        const soundIcon = soundBtn ? soundBtn.querySelector('.sound-icon') : null;
        
        const titleEl = card.querySelector('.avozova-post-title');
        const titleA = titleEl ? titleEl.querySelector('a') : null;

        const excerptContainer = card.querySelector('.avozova-post-excerpt');
        const excerptP = excerptContainer ? excerptContainer.querySelector('p') : null;

        let isMuted = false;

        if (!excerptP || !titleA || !excerptContainer) return;

        // जब कार्ड या एक्सरपट पर क्लिक/टच हो
        excerptContainer.addEventListener('click', function (e) {
            e.preventDefault();

            const isAlreadyActive = card.classList.contains('is-title-playing') || card.classList.contains('is-excerpt-playing');
            stopAllAudioAndTickers();

            if (!isAlreadyActive) {
                // --- चरण 1: पहले टाइटल टिकर शुरू होगा ---
                card.classList.add('is-title-playing');

                const titleWidth = titleA.scrollWidth;
                const containerWidth = titleEl.clientWidth;

                // अगर टाइटल बॉक्स से बड़ा है तभी टिकर चलेगा, वरना सीधे एक्सरपट पर जाएंगे
                if (titleWidth > containerWidth) {
                    const overflowDist = titleWidth - containerWidth + 15;
                    const titleDuration = Math.max(overflowDist / 25, 2.5); // गति कंट्रोल

                    titleA.style.setProperty('--scroll-dist', `-${overflowDist}px`);
                    titleA.style.animation = `avozovaTitleScroll ${titleDuration}s linear forwards`;

                    // जब टाइटल का एनिमेशन पूरा खत्म हो जाएगा (रीसेट हो जाएगा)
                    titleA.addEventListener('animationend', function onTitleEnd() {
                        titleA.removeEventListener('animationend', onTitleEnd);
                        titleA.style.animation = '';
                        card.classList.remove('is-title-playing');

                        // --- चरण 2: टाइटल खत्म होते ही अब एक्सरपट (स्क्रिप्ट) टिकर और आवाज़ शुरू होगी ---
                        startExcerptAndAudio();
                    }, { once: true });

                } else {
                    // अगर टाइटल छोटा है तो बिना रुके तुरंत एक्सरपट चालू कर दें
                    card.classList.remove('is-title-playing');
                    startExcerptAndAudio();
                }
            }
        });

        function startExcerptAndAudio() {
            card.classList.add('is-excerpt-playing', 'is-playing');

            const textWidth = excerptP.scrollWidth;
            const pixelsPerSecond = 28; 
            let calculatedDuration = textWidth / pixelsPerSecond;
            if (calculatedDuration < 12) calculatedDuration = 12;

            excerptP.style.animationDuration = calculatedDuration + 's';
            excerptP.style.animationPlayState = 'running';

            if (!isMuted) {
                playAudio(excerptP.textContent || excerptP.innerText);
            }
        }

        if (soundBtn && soundIcon) {
            soundBtn.addEventListener('click', function (e) {
                e.preventDefault();
                isMuted = !isMuted;
                if (isMuted) {
                    soundIcon.className = 'fas fa-volume-mute sound-icon';
                    if (synth && synth.speaking) synth.cancel();
                } else {
                    soundIcon.className = 'fas fa-volume-up sound-icon';
                    if (card.classList.contains('is-excerpt-playing') && synth) {
                        playAudio(excerptP.textContent || excerptP.innerText);
                    }
                }
            });
        }

        function playAudio(text) {
            if (isMuted || !synth) return;
            synth.cancel();
            activeUtterance = new SpeechSynthesisUtterance(text);
            activeUtterance.lang = 'hi-IN';
            activeUtterance.rate = 0.95;
            synth.speak(activeUtterance);
        }
    });
});