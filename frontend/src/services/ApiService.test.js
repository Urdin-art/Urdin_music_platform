import axios from 'axios';
import * as ApiService from './ApiService';

jest.mock('axios');

describe('ApiService', () => {
    afterEach(() => {
        jest.clearAllMocks();
    });

    it('should login a user', async () => {
        const credentials = { username: 'test', password: 'password' };
        axios.post.mockResolvedValue({ data: { token: 'test-token' } });
        const response = await ApiService.login(credentials);
        expect(axios.post).toHaveBeenCalledWith('/login', credentials);
        expect(response.data.token).toBe('test-token');
    });

    it('should get all songs', async () => {
        axios.get.mockResolvedValue({ data: [{ id: 1, title: 'Song 1' }] });
        const response = await ApiService.getSongs();
        expect(axios.get).toHaveBeenCalledWith('/songs');
        expect(response.data.length).toBe(1);
    });
});
