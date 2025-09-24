import React, { useState, useRef, useEffect } from 'react';
import Subtitle from './Subtitle';
import { Card, CardContent, IconButton, Slider, Grid, Typography } from '@mui/material';
import {
    PlayArrow, Pause, VolumeUp, VolumeOff, Repeat, RepeatOne, Shuffle
} from '@mui/icons-material';

const Player = ({ src, vtt_path, isOffline }) => {
    const audioRef = useRef(null);
    const [isPlaying, setIsPlaying] = useState(false);
    const [volume, setVolume] = useState(1);
    const [isMuted, setIsMuted] = useState(false);
    const [isRepeat, setIsRepeat] = useState(false);
    const [isShuffle, setIsShuffle] = useState(false);
    const [currentTime, setCurrentTime] = useState(0);
    const [duration, setDuration] = useState(0);

    const togglePlay = async () => {
        if (isOffline) {
            const cache = await caches.open('audio');
            const response = await cache.match(src);
            if (!response) {
                if ('serviceWorker' in navigator && 'SyncManager' in window) {
                    navigator.serviceWorker.ready.then(function(reg) {
                        return reg.sync.register(`download-${src}`);
                    });
                }
                return;
            }
        }

        if (isPlaying) {
            audioRef.current.pause();
        } else {
            audioRef.current.play();
        }
        setIsPlaying(!isPlaying);
    };

    const handleVolumeChange = (e, newValue) => {
        setVolume(newValue);
        audioRef.current.volume = newValue;
    };

    const toggleMute = () => {
        setIsMuted(!isMuted);
        audioRef.current.muted = !isMuted;
    };

    const handleTimeSliderChange = (e, newValue) => {
        audioRef.current.currentTime = newValue;
        setCurrentTime(newValue);
    };

    useEffect(() => {
        const audio = audioRef.current;
        const handleTimeUpdate = () => setCurrentTime(audio.currentTime);
        const handleLoadedMetadata = () => setDuration(audio.duration);

        audio.addEventListener('timeupdate', handleTimeUpdate);
        audio.addEventListener('loadedmetadata', handleLoadedMetadata);

        return () => {
            audio.removeEventListener('timeupdate', handleTimeUpdate);
            audio.removeEventListener('loadedmetadata', handleLoadedMetadata);
        };
    }, []);

    return (
        <Card>
            <CardContent>
                <audio ref={audioRef} src={src} loop={isRepeat} />
                <Grid container spacing={2} alignItems="center">
                    <Grid item>
                        <IconButton onClick={togglePlay}>
                            {isPlaying ? <Pause /> : <PlayArrow />}
                        </IconButton>
                    </Grid>
                    <Grid item xs>
                        <Slider
                            aria-label="time-indicator"
                            size="small"
                            value={currentTime}
                            min={0}
                            step={1}
                            max={duration}
                            onChange={handleTimeSliderChange}
                        />
                    </Grid>
                    <Grid item>
                        <IconButton onClick={toggleMute}>
                            {isMuted ? <VolumeOff /> : <VolumeUp />}
                        </IconButton>
                    </Grid>
                    <Grid item xs>
                        <Slider
                            aria-label="Volume"
                            size="small"
                            value={volume}
                            min={0}
                            max={1}
                            step={0.1}
                            onChange={handleVolumeChange} />
                    </Grid>
                    <Grid item>
                        <IconButton onClick={() => setIsRepeat(!isRepeat)}>
                            {isRepeat ? <RepeatOne /> : <Repeat />}
                        </IconButton>
                    </Grid>
                    <Grid item>
                        <IconButton onClick={() => setIsShuffle(!isShuffle)}>
                            <Shuffle color={isShuffle ? 'primary' : 'inherit'} />
                        </IconButton>
                    </Grid>
                </Grid>
                <Subtitle src={vtt_path} currentTime={currentTime} />
            </CardContent>
        </Card>
    );
};

export default Player;
