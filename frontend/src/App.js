import React, { useState, useEffect } from 'react';
import { ThemeProvider, CssBaseline } from '@mui/material';
import Layout from './components/Layout';
import Player from './components/Player';
import Playlist from './components/Playlist';
import TermsModal from './components/TermsModal';
import ContactModal from './components/ContactModal';
import theme from './theme';
import { Button, Typography } from '@mui/material';

function App() {
  const [isContactModalOpen, setIsContactModalOpen] = useState(false);
  const [isOffline, setIsOffline] = useState(!navigator.onLine);

  useEffect(() => {
    const handleOffline = () => setIsOffline(true);
    const handleOnline = () => setIsOffline(false);

    window.addEventListener('offline', handleOffline);
    window.addEventListener('online', handleOnline);

    return () => {
      window.removeEventListener('offline', handleOffline);
      window.removeEventListener('online', handleOnline);
    };
  }, []);

  return (
    <ThemeProvider theme={theme}>
      <CssBaseline />
      <Layout>
        <TermsModal />
        <Button variant="contained" onClick={() => setIsContactModalOpen(true)}>Contact Us</Button>
        <ContactModal isOpen={isContactModalOpen} onClose={() => setIsContactModalOpen(false)} />
        <h1>Hello World</h1>
        {isOffline && <p>You are offline</p>}
        <Player src="/sample.mp3" vtt_path="/sample.vtt" />
        <Playlist isOffline={isOffline} />
      </Layout>
    </ThemeProvider>
  );
}

export default App;
