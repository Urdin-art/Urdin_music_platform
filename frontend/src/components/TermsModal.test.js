import { render, screen, fireEvent } from '@testing-library/react';
import TermsModal from './TermsModal';

describe('TermsModal', () => {
  beforeEach(() => {
    localStorage.clear();
  });

  test('renders when terms are not accepted', () => {
    render(<TermsModal />);
    expect(screen.getByText('Terms and Conditions')).toBeInTheDocument();
  });

  test('does not render when terms are accepted', () => {
    localStorage.setItem('terms_accepted', 'true');
    render(<TermsModal />);
    expect(screen.queryByText('Terms and Conditions')).not.toBeInTheDocument();
  });

  test('sets flag in localStorage and closes when accepted', () => {
    render(<TermsModal />);
    const acceptButton = screen.getByText('Accept');
    fireEvent.click(acceptButton);
    expect(localStorage.getItem('terms_accepted')).toBe('true');
    expect(screen.queryByText('Terms and Conditions')).not.toBeInTheDocument();
  });
});
