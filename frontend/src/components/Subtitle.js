import React, { useState, useEffect } from 'react';
const { Parser } = require('webvtt-parser');

const Subtitle = ({ src, currentTime }) => {
    const [cues, setCues] = useState([]);
    const [currentCue, setCurrentCue] = useState(null);

    useEffect(() => {
        if (src) {
            fetch(src)
                .then(response => response.text())
                .then(text => {
                    const parser = new Parser();
                    const tree = parser.parse(text, 'metadata');
                    setCues(tree.cues);
                });
        }
    }, [src]);

    useEffect(() => {
        const activeCue = cues.find(cue => currentTime >= cue.startTime && currentTime <= cue.endTime);
        setCurrentCue(activeCue);
    }, [currentTime, cues]);

    const getCueIndex = (cue) => {
        return cues.findIndex(c => c.id === cue.id);
    };

    const getPreviousCue = () => {
        if (!currentCue) return null;
        const index = getCueIndex(currentCue);
        return index > 0 ? cues[index - 1] : null;
    };

    const getNextCue = () => {
        if (!currentCue) return null;
        const index = getCueIndex(currentCue);
        return index < cues.length - 1 ? cues[index + 1] : null;
    };

    return (
        <div className="subtitle-container">
            <div className="previous-cue">{getPreviousCue()?.text}</div>
            <div className="current-cue">{currentCue?.text}</div>
            <div className="next-cue">{getNextCue()?.text}</div>
        </div>
    );
};

export default Subtitle;
