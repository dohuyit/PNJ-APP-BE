db.brands.updateMany(
  { logo_file_id: { $exists: true } },
  { $rename: { logo_file_id: 'showcase_image_file_id' } }
);

db.brands.updateMany(
  { cover_file_id: { $exists: true } },
  [
    {
      $set: {
        cover_file_ids: {
          $cond: [
            { $and: [{ $ne: ['$cover_file_id', null] }, { $ne: ['$cover_file_id', ''] }] },
            ['$cover_file_id'],
            [],
          ],
        },
      },
    },
    { $unset: 'cover_file_id' },
  ]
);

db.brands.updateMany(
  { cover_file_ids: { $exists: false } },
  { $set: { cover_file_ids: [] } }
);

db.brands.updateMany(
  { logo_file_id: { $exists: false } },
  { $set: { logo_file_id: null } }
);
