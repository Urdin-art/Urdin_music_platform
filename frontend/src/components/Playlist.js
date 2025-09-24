import React, { useState, useEffect } from 'react';
import { getPlaylists } from '../services/ApiService';
import { List, ListItem, ListItemText, Typography, ListSubheader, Paper } from '@mui/material';

const Playlist = ({ isOffline }) => {
    const [playlists, setPlaylists] = useState([]);
    const [cachedSongs, setCachedSongs] = useState(new Set());

    useEffect(() => {
        getPlaylists().then(response => {
            setPlaylists(response.data);
        });
    }, []);

    useEffect(() => {
        if (isOffline) {
            const checkCachedSongs = async () => {
                const cache = await caches.open('audio');
                const requests = await cache.keys();
                const urls = requests.map(req => new URL(req.url).pathname);
                setCachedSongs(new Set(urls));
            };
            checkCachedSongs();
        }
    }, [isOffline]);

    const isCached = (song) => {
        return cachedSongs.has(song.mp3_path);
    };

    return (
        <Paper elevation={3}>
            <List>
                <ListSubheader>
                    <Typography variant="h5">Playlists</Typography>
                </ListSubheader>
                {playlists.map(playlist => (
                    <React.Fragment key={playlist.id}>
                        <ListSubheader>{playlist.name}</ListSubheader>
                        {playlist.songs.map(song => (
                            <ListItem key={song.id} disabled={isOffline && !isCached(song)}>
                                <ListItemText primary={song.title} />
                            </ListItem>
                        ))}
                    </React.Fragment>
                ))}
            </List>
        </Paper>
    );
};

export default Playlist;
