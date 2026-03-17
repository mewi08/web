document.addEventListener("DOMContentLoaded", function () {

    const video = document.getElementById("video");
    if (!video) return;

    const userId   = video.dataset.userId;
    const courseId = video.dataset.courseId;
    const courseName = video.dataset.courseName;
    console.log("courseName:", courseName);
    
    let lastSent   = -1;
    let isSending  = false;
    let watchedSegments = new Set(); 

    video.addEventListener("timeupdate", () => {
        if (!video.duration) return;

        // Registrar cada segundo visto
        const current = Math.floor(video.currentTime);
        watchedSegments.add(current);

        if (current % 10 === 0 && current !== lastSent) {
            lastSent = current;
            sendProgress();
        }
    });

    video.addEventListener("pause", () => {
        if (!video.ended) sendProgress();
    });

    video.addEventListener("ended", () => {
        sendProgress();
    });

    window.addEventListener("beforeunload", () => {
        const videoId = video.dataset.videoId;
        if (!videoId) return;

        const duration = Math.floor(video.duration);
        if (!duration) return;

        // Usar segundos únicos vistos, no currentTime
        const watched    = watchedSegments.size;
        const percentage = Math.min(100, Math.floor((watched / duration) * 100));

        navigator.sendBeacon(
            "/web/api/save_progress.php",
            JSON.stringify({
                user_id: userId,
                course_id: courseId,
                course_name: courseName,
                video_id: videoId,
                watched_seconds: watched,
                percentage: percentage,
                status: percentage >= 95 ? "completed" : "in progress"
            })
        );
    });

    function sendProgress() {
        const videoId = video.dataset.videoId;
        if (!videoId || isSending || !video.duration) return;

        isSending = true;

        const duration = Math.floor(video.duration);
        if (!duration) { isSending = false; return; }

        const watched    = watchedSegments.size;
        const percentage = Math.min(100, Math.floor((watched / duration) * 100));
        const status     = percentage >= 95 ? "completed" : "in progress";

        fetch("/web/api/save_progress.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                user_id: userId,
                course_id: courseId,
                course_name: courseName,
                video_id: videoId,
                watched_seconds: watched,
                percentage: percentage,
                status: status
            })
        })
        .catch(err => console.error("Error sending progress:", err))
        .finally(() => { isSending = false; });
    }

});