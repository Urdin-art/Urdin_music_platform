import { render, screen, fireEvent } from '@testing-library/react';
import ContactModal from './ContactModal';
import * as ApiService from '../services/ApiService';

jest.mock('../services/ApiService');

test('renders the contact modal and handles submission', async () => {
  const handleClose = jest.fn();
  ApiService.sendContactMessage.mockResolvedValue({ data: {} });

  render(<ContactModal isOpen={true} onClose={handleClose} />);

  expect(screen.getByText('Contact Us')).toBeInTheDocument();

  fireEvent.change(screen.getByPlaceholderText('Your email'), {
    target: { value: 'test@example.com' },
  });

  fireEvent.change(screen.getByPlaceholderText('Your message'), {
    target: { value: 'Hello World' },
  });

  fireEvent.click(screen.getByText('Send'));

  await screen.findByText('Send'); // Wait for the async operation to complete

  expect(ApiService.sendContactMessage).toHaveBeenCalledWith({
    email: 'test@example.com',
    message: 'Hello World',
  });

  expect(handleClose).toHaveBeenCalledTimes(1);
});
