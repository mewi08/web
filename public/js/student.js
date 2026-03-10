function initStudent() {
    if (!window.STUDENT_DATA || !STUDENT_DATA.videos) {
        console.error("No video data found");
        return;
    }
    renderVideos(STUDENT_DATA.videos);
}

function renderVideos(videos) {
    const container = document.getElementById('videoList');

    if (videos.length === 0) {
        container.innerHTML = '<div class="col"><div class="alert alert-info">No videos available at the moment.</div></div>';
        return;
    }

    container.innerHTML = videos.map(v => `
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">${escapeHtml(v.title)}</h5>
                    <p class="card-text text-muted">${escapeHtml(v.description)}</p>
                    <p class="card-text">
                        <small class="text-muted">Duration: ${formatDuration(v.duration_seconds)}</small>
                    </p>
                </div>
                <div class="card-footer bg-white border-0">
                    <button class="btn btn-primary w-100 play-btn"
                        data-id="${v.id}"
                        data-url="${v.video_url}"
                        data-title="${escapeHtml(v.title)}">
                        Watch Video
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

function formatDuration(seconds) {
    const hrs = Math.floor(seconds / 3600);
    const min = Math.floor((seconds % 3600) / 60);
    const sec = seconds % 60;
    return `${hrs}:${min.toString().padStart(2,'0')}:${sec.toString().padStart(2,'0')}`;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

document.addEventListener("click", function(e) {
    if (e.target.classList.contains("play-btn")) {
        const id    = e.target.dataset.id;
        const url   = e.target.dataset.url;
        const title = e.target.dataset.title;
        playVideo(id, url, title);
    }
});

function playVideo(id, url, title) {
    const video  = document.getElementById('video');
    const source = document.getElementById('videoSource');
    const modal  = new bootstrap.Modal(document.getElementById('videoModal'));
    source.src            = url;
    video.dataset.videoId = id;
    document.getElementById('videoTitle').textContent = title;
    video.load();
    modal.show();
}