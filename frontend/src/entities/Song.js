class Song {
    constructor(id, title, author, album, duration, mp3_path, jpg_path, mp4_path, png_path, vtt_path) {
        this.id = id;
        this.title = title;
        this.author = author;
        this.album = album;
        this.duration = duration;
        this.mp3_path = mp3_path;
        this.jpg_path = jpg_path;
        this.mp4_path = mp4_path;
        this.png_path = png_path;
        this.vtt_path = vtt_path;
    }
}

export default Song;
