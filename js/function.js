
function idle_timer(){
    //Milliseconds 60000 = 1 Minute
    var timeoutDuration = 6000;
    var startTime = new Date().getTime();

    document.addEventListener('mousemove', resetTimer);
    document.addEventListener('keydown', resetTimer);

    function resetTimer() {
    startTime = new Date().getTime();
    }

    setInterval(function() {
    var currentTime = new Date().getTime();
    var elapsedTime = currentTime - startTime;
    
    if (elapsedTime > timeoutDuration) {
        window.location.href = 'logout.php';
    }
    }, 1000);
}

export { idle_timer };