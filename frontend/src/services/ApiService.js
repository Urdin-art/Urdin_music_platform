import axios from 'axios';

const ApiService = axios.create({
    baseURL: process.env.REACT_APP_API_URL,
    headers: {
        'Content-Type': 'application/json',
    },
});

export const login = (credentials) => {
    return ApiService.post('/login', credentials);
};

export const logout = () => {
    return ApiService.post('/logout');
};

export const getSongs = () => {
    return ApiService.get('/songs');
};

export const getSong = (id) => {
    return ApiService.get(`/songs/${id}`);
};

export const createSong = (song) => {
    return ApiService.post('/songs', song);
};

export const updateSong = (id, song) => {
    return ApiService.put(`/songs/${id}`, song);
};

export const deleteSong = (id) => {
    return ApiService.delete(`/songs/${id}`);
};

export const getPlaylists = () => {
    return ApiService.get('/playlists');
};

export const getPlaylist = (id) => {
    return ApiService.get(`/playlists/${id}`);
};

export const createPlaylist = (playlist) => {
    return ApiService.post('/playlists', playlist);
};

export const updatePlaylist = (id, playlist) => {
    return ApiService.put(`/playlists/${id}`, playlist);
};

export const deletePlaylist = (id) => {
    return ApiService.delete(`/playlists/${id}`);
};

export const getConfigurations = () => {
    return ApiService.get('/configurations');
};

export const createConfiguration = (config) => {
    return ApiService.post('/configurations', config);
};

export const updateConfiguration = (id, config) => {
    return ApiService.put(`/configurations/${id}`, config);
};

export const deleteConfiguration = (id) => {
    return ApiService.delete(`/configurations/${id}`);
};

export const getThemes = () => {
    return ApiService.get('/themes');
};

export const createTheme = (theme) => {
    return ApiService.post('/themes', theme);
};

export const updateTheme = (id, theme) => {
    return ApiService.put(`/themes/${id}`, theme);
};

export const deleteTheme = (id) => {
    return ApiService.delete(`/themes/${id}`);
};

export const getStatistics = () => {
    return ApiService.get('/statistics');
};

export const createStatistic = (stat) => {
    return ApiService.post('/statistics', stat);
};

export const deleteAllStatistics = () => {
    return ApiService.delete('/statistics/0');
};

export const sendContactMessage = (message) => {
    return ApiService.post('/contact', message);
};

export default ApiService;
