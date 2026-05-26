
  const beamsClient = new PusherPushNotifications.Client({
    instanceId: 'a1583c67-6c83-4938-a337-66a47f07b54f',
  });

  beamsClient.start()
    .then(() => beamsClient.addDeviceInterest('hello'))
    .then(() => console.log('Successfully registered and subscribed!'))
    .catch(console.error);
