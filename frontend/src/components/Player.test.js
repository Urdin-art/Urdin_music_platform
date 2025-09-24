import { render, fireEvent, screen } from '@testing-library/react';
import Player from './Player';

// Mocking HTMLMediaElement methods
window.HTMLMediaElement.prototype.play = jest.fn();
window.HTMLMediaElement.prototype.pause = jest.fn();

test('renders the player and toggles play/pause', () => {
  render(<Player src="/sample.mp3" />);
  
  const playButton = screen.getByText(/Play/i);
  expect(playButton).toBeInTheDocument();

  // Click play
  fireEvent.click(playButton);
  expect(window.HTMLMediaElement.prototype.play).toHaveBeenCalled();
  expect(screen.getByText(/Pause/i)).toBeInTheDocument();

  // Click pause
  fireEvent.click(screen.getByText(/Pause/i));
  expect(window.HTMLMediaElement.prototype.pause).toHaveBeenCalled();
  expect(screen.getByText(/Play/i)).toBeInTheDocument();
});
