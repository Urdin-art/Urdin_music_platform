import { render, screen, fireEvent, waitFor } from '@testing-library/react';
import App from '../App';
import * as ApiService from '../services/ApiService';

jest.mock('../services/ApiService');

describe('App Integration', () => {
  beforeEach(() => {
    localStorage.clear();
    ApiService.getPlaylists.mockResolvedValue({ data: [
      {
        id: 1,
        name: 'Integration Test Playlist',
        songs: [{ id: 1, title: 'Integration Song' }],
      },
    ]});
  });

  test('user can accept terms and see playlist', async () => {
    render(<App />);

    // 1. User sees and accepts terms
    const acceptButton = screen.getByText('Accept');
    expect(acceptButton).toBeInTheDocument();
    fireEvent.click(acceptButton);
    expect(screen.queryByText('Terms and Conditions')).not.toBeInTheDocument();

    // 2. User sees the playlist
    await waitFor(() => {
      expect(screen.getByText('Integration Test Playlist')).toBeInTheDocument();
    });
    expect(screen.getByText('Integration Song')).toBeInTheDocument();
  });
});
