@php
function video_signed_url(string $path, int $ttl = 300)
{
$exp = time() + $ttl;
$msg = $path . '|' . $exp;

$sig = hash_hmac('sha256', $msg, env('STREAM_SECRET'));

return "https://cdn.websitehoinghi.com{$path}?exp={$exp}&sig={$sig}";
}

// $url = video_signed_url('/hls_output/video001/720p.m3u8');
// echo $url; die();
@endphp
<video id="player" controls style="width:100%; max-width:900px;margin:auto;display:block;"></video>
<script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
<script>
    var video = document.getElementById('player');
var url = 'https://cdn.websitehoinghi.com/hls_output/video001/720p.m3u8?exp=1763536299&sig=97d975165f6961dc9e6fbe1c7677d52ff80ed94f215ad2a142d9822a323f8377';

if (video.canPlayType('application/vnd.apple.mpegurl')) {
    // Safari iOS, macOS
    video.src = url;
} else if (Hls.isSupported()) {
    // Chrome, Firefox, Edge, Android
    var hls = new Hls();
    hls.loadSource(url);
    hls.attachMedia(video);
} else {
    // fallback
    video.src = url;
}

video.play();
</script>