import React, { useState, useEffect } from 'react';
import { Modal, Card, CardContent, Typography, Button, Box } from '@mui/material';

const style = {
    position: 'absolute',
    top: '50%',
    left: '50%',
    transform: 'translate(-50%, -50%)',
    width: 400,
    bgcolor: 'background.paper',
    border: '2px solid #000',
    boxShadow: 24,
    p: 4,
};

const TermsModal = () => {
    const [isOpen, setIsOpen] = useState(false);

    useEffect(() => {
        const hasAccepted = localStorage.getItem('terms_accepted');
        if (!hasAccepted) {
            setIsOpen(true);
        }
    }, []);

    const handleAccept = () => {
        localStorage.setItem('terms_accepted', 'true');
        setIsOpen(false);
    };

    return (
        <Modal open={isOpen}>
            <Box sx={style}>
                <Typography variant="h6" component="h2">
                    Terms and Conditions
                </Typography>
                <Typography sx={{ mt: 2 }}>
                    This is a sample terms and conditions text.
                </Typography>
                <Button onClick={handleAccept} sx={{ mt: 2 }}>Accept</Button>
            </Box>
        </Modal>
    );
};

export default TermsModal;
