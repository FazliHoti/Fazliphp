const music = new Audio();
const playBtn = document.querySelector('#play-trigger');
let isPlaying = false;

function playSong(file, title, artist) {
    if (music.src !== file) {
        music.src = file;
    }

    document.getElementById('p-title').innerText = title;
    document.getElementById('p-artist').innerText = artist;

    if (!isPlaying) {
        music.play();
    } else {
        music.pause();
    }
}

music.addEventListener('play', () => {
    isPlaying = true;
    if (playBtn) playBtn.innerText = 'Pause';
});

music.addEventListener('pause', () => {
    isPlaying = false;
    if (playBtn) playBtn.innerText = 'Play';
});

music.ontimeupdate = () => {
    if (!music.duration || Number.isNaN(music.duration)) return;
    const progress = (music.currentTime / music.duration) * 100;
    const progressFill = document.querySelector('.progress-fill');
    if (progressFill) progressFill.style.width = `${progress}%`;
};

if (playBtn) {
    playBtn.addEventListener('click', () => {
        if (isPlaying) {
            music.pause();
        } else {
            music.play();
        }
    });
}
