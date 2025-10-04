import React, { useState, useEffect } from "react";
import moment from "moment";

const TodaysRates = () => {
    const [rate, setRate] = useState(null);

    useEffect(() => {
        fetch('http://127.0.0.1:8000/rate')
            .then(response => response.json())
            .then(data => {
                setRate(data);
            })
            .catch(error => console.error('Error fetching rate:', error));
    }, []);

    return (
        <div className="container">
            {rate ? (
                <div>
                    <h1>Today's Rate</h1>
                    <p>{JSON.stringify(rate)}</p>
                </div>
            ) : (
                <p>Loading...</p>
            )}
        </div>
    );
};

export default TodaysRates;
