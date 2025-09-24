import { render, screen, waitFor } from '@testing-library/react';
import Playlist from './Playlist';
import * as ApiService from '../services/ApiService';

jest.mock('../services/ApiService');

test('renders playlists and songs', async () => {
  const mockPlaylists = [
    {
      id: 1,
      name: 'My Awesome Playlist',
      songs: [
        { id: 1, title: 'Song A' },
        { id: 2, title: 'Song B' },
      ],
    },
  ];

  ApiService.getPlaylists.mockResolvedValue({ data: mockPlaylists });

  render(<Playlist />);

  // Wait for the component to update with the fetched data
  await waitFor(() => {
    expect(screen.getByText('My Awesome Playlist')).toBeInTheDocument();
  });

  expect(screen.getByText('Song A')).toBeInTheDocument();
  expect(screen.getByText('Song B')).toBeInTheDocument();
});
