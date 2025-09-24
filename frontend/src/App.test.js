import { render } from '@testing-library/react';
import App from './App';
import * as ApiService from './services/ApiService';

jest.mock('./services/ApiService');

test('renders without crashing', () => {
  ApiService.getPlaylists.mockResolvedValue({ data: [] });
  render(<App />);
});
